<?php

namespace App\Http\Controllers;

use App\Models\BugAttachment;
use App\Models\Feature;
use App\Models\FeatureAction;
use App\Models\TestCase;
use App\Models\TestCaseType;
use App\Models\TestType;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;

class DocController extends Controller
{
    public function index(Request $request)
    {
        $features = FeatureAction::with('feature.module')->get()->groupBy(function($q){
            return $q->feature->module->name . ' - ' . $q->feature->name;
        });
        if($request->test_features){
            return $features;
        }
        // return $c;
        // $features = Feature::with('module')->get()
        //     ->groupBy(function($q){
        //         return $q->module->name;
        //     });
        $query = TestCase::query();
        if ($request->filled('nama_modul')) {
            $query->where(function($q) use ($request){
                $q->whereHas('featureAction.feature.module', function ($q) use ($request){
                    $q->where('name', 'like', '%' . $request->nama_modul . '%');
                })->orWhereHas('featureAction.feature', function ($q) use ($request){
                    $q->where('name', 'like', '%' . $request->nama_modul . '%');
                });
            });
        }
        if ($request->filled('actions')) {
            $query->where(function($q) use ($request){
                $q->whereHas('featureAction', function ($q) use ($request){
                    $q->where('name', 'like', '%' . $request->actions . '%');
                });
            });
        }
        if ($request->filled('keyword')) {
            $keyword = $request->keyword;
            $query->where(function ($q) use ($keyword) {
                $q->where('precondition', 'like', "%$keyword%")
                ->orWhere('steps', 'like', "%$keyword%")
                ->orWhere('test_data', 'like', "%$keyword%")
                ->orWhere('expected_result', 'like', "%$keyword%")
                ->orWhere('actual_result', 'like', "%$keyword%");
            });
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        $data = $query->paginate(10)->withQueryString();        
        return view('doc.index', compact('data','features'));
    }
    public function create($featureActionID)
    {
        $data['feature_action'] = FeatureAction::whereId($featureActionID)->first();
        $data['test_type'] = TestType::get();
        $data['fills'] = TestCase::where('feature_action_id',$featureActionID)->latest()->first();
        return view('doc.create', compact('data'));
    }
    public function edit($id)
    {
        $testCase = TestCase::with('bugAttachments')->findOrFail($id);
        $selectedTestTypes = $testCase->testType->pluck('name')->toArray();

        $data = [
            'feature_action' => $testCase->featureAction,
            'test_type'      => TestType::get(),
        ];

        return view('doc.edit', compact('testCase', 'data','selectedTestTypes'));
    }
    public function update(Request $request, $id)
    {
        $testCase = TestCase::findOrFail($id);
        if ($testCase->status == "error" && ($request->status != "error")){
            TestCase::whereId($id)->update([
                'bug_solved_at' => now()
            ]);
        }
        // Validasi
        $request->validate([
            'precondition'       => 'required|string',
            'steps'              => 'required|string',
            'expected_result'    => 'required|string',
            'actual_result'      => 'nullable|string',
            'status_id'          => 'required',
            'test_data'          => 'required',
            'test_type'          => 'required|array',
            'evidence.*'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'delete_evidence'    => 'nullable|array', // id attachment yang ingin dihapus
        ]);

        // ===== UPDATE DATA TEST CASE =====
        $testCase->update([
            'feature_action_id' => $request->feature_action_id,
            'precondition'      => $request->precondition,
            'steps'             => $request->steps,
            'test_data'         => $request->test_data,
            'expected_result'   => $request->expected_result,
            'actual_result'     => $request->actual_result,
            'status'            => $request->status_id,
        ]);

        // ===== UPDATE TEST CASE TYPE =====
        // Hapus dulu yang lama
        TestCaseType::where('test_case_id', $testCase->id)->delete();
        foreach ($request->test_type as $test_type) {
            $type = TestType::firstOrCreate(['name' => $test_type]);
            TestCaseType::create([
                'test_case_id' => $testCase->id,
                'test_type_id' => $type->id,
            ]);
        }

        // ===== HAPUS EVIDENCE LAMA (jika dipilih) =====
        if ($request->filled('delete_evidence')) {
            $toDelete = BugAttachment::whereIn('id', $request->delete_evidence)
                ->where('test_case_id', $testCase->id)
                ->get();

            foreach ($toDelete as $attachment) {
                // Hapus file di storage
                Storage::disk('public')->delete($attachment->path);
                $attachment->delete();
            }
        }

        // ===== UPLOAD EVIDENCE BARU =====
        if ($request->hasFile('evidence')) {
            foreach ($request->file('evidence') as $file) {
                $extension = $file->getClientOriginalExtension();
                $filename = 'TC-' . $testCase->id . '-' . time() . '.' . $extension;
                $path = $file->storeAs('test_cases/'.$testCase->id, $filename, 'public');

                BugAttachment::create([
                    'test_case_id' => $testCase->id,
                    'path'         => $path,
                ]);

                TestCase::whereId($id)->update([
                    'bug_attachment' => 'https://github.com/cyclops77/Q0m__90/tree/main/test_cases/'.$id
                ]);
                // Optional: update GitHub
                $this->uploadToGitHub(storage_path('app/public/' . $path), $path);
            }
        }

        return redirect()->route('doc.edit', $testCase->id)
            ->with('success', 'Test Case updated successfully!');
    }

    public function store(Request $request)
    {
        // return $request->all();
        $request->validate([
            'precondition'       => 'required|string',
            'steps'              => 'required|string',
            'expected_result'    => 'required|string',
            'actual_result'      => 'nullable|string',
            'status_id'          => 'required',

            'test_data'          => 'required',

            'evidence.*'         => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // ====== TEST CASE DATA CREATE ====== //
        $testCase = TestCase::create([
            'feature_action_id'     => $request->feature_action_id,
            'precondition'          => $request->precondition,
            'steps'                 => $request->steps,
            'test_data'             => $request->test_data,
            'expected_result'       => $request->expected_result,
            'actual_result'         => $request->actual_result,
            'status'                => $request->status_id,
        ]);


        // ====== TEST CASE TYPE CREATE ====== //
        foreach ($request->test_type as $test_type) {
            $type = TestType::firstOrCreate(
                ['name' => $test_type],
            );
            TestCaseType::create([
                'test_case_id'      => $testCase->id,
                'test_type_id'      => $type->id,
            ]);
        }

        // ====== TEST EVIDENCE CREATE ====== //
        // if ($request->hasFile('evidence')) {
        //     foreach ($request->file('evidence') as $file) {
        //         $path = $file->store('test_cases/evidence', 'public');
        //         BugAttachment::create([
        //             'test_case_id'  => $testCase->id,
        //             'path'          => $path,
        //         ]);
        //         $this->uploadToGitHub(storage_path('app/public/' . $path), $path);                
        //     }
        // }   

        if ($request->hasFile('evidence')) {
            foreach ($request->file('evidence') as $file) {
                // Ambil ekstensi file
                $extension = $file->getClientOriginalExtension();

                // Buat nama file custom, misal: TC-{test_case_id}-{timestamp}.{ext}
                $filename = 'TC-' . $testCase->id . '-' . time() . '.' . $extension;

                // Simpan file di storage dengan nama custom
                $path = $file->storeAs('test_cases/'.$testCase->id, $filename, 'public');

                BugAttachment::create([
                    'test_case_id'  => $testCase->id,
                    'path'          => $path,
                ]);
                TestCase::whereId($testCase->id)->update([
                    'bug_attachment' => 'https://github.com/cyclops77/Q0m__90/tree/main/test_cases/'.$testCase->id
                ]);

                // Upload ke GitHub dengan nama sama
                $this->uploadToGitHub(storage_path('app/public/' . $path), $path);
            }
        }

    }
    private function uploadToGitHub($localPath, $repoPath)
    {
        $token = env('GITHUB_TOKEN');
        $repo = env('GITHUB_REPO');
        $branch = env('GITHUB_BRANCH');

        // Encode file ke base64
        $content = base64_encode(file_get_contents($localPath));

        // Cek dulu apakah file sudah ada di repo
        $response = Http::withHeaders([
            'Authorization' => "token $token",
            'Accept'        => 'application/vnd.github+json',
        ])->get("https://api.github.com/repos/$repo/contents/$repoPath");

        $data = $response->json();

        $payload = [
            'message' => "Upload $repoPath via Laravel",
            'content' => $content,
            'branch'  => $branch,
        ];

        // Jika file sudah ada, perlu SHA untuk update
        if (isset($data['sha'])) {
            $payload['sha'] = $data['sha'];
        }

        // PUT request untuk create/update file
        Http::withHeaders([
            'Authorization' => "token $token",
            'Accept'        => 'application/vnd.github+json',
        ])->put("https://api.github.com/repos/$repo/contents/$repoPath", $payload);
    }

}
