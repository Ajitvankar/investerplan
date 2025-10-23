<?php

namespace App\Http\Controllers;

use App\Models\Levels;
use App\Http\Requests\StoreLevelsRequest;
use App\Http\Requests\UpdateLevelsRequest;
use Illuminate\Http\Request;
use App\Models\User;

class LevelsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        // $levels = Levels::all();
        // return response()->json($levels);

        $perPage = $request->get('per_page', 10);
        return Levels::paginate($perPage);
    }

    public function levelUser(Request $request)
    {
        $login_id = $request->get('user_id');
        $user_id[] = $login_id;
        // $User = User::find($user_id);
        $Levels = Levels::get();
        $Levelwiseuser = array();
        if($Levels){
            foreach($Levels as $key => $val){
                $User = User::withSum(['Investments as total_investment' => function ($q) {
                        $q->where('status', 'success');
                    }], 'amount')->whereIn('parent_id',$user_id)->get()->all();
                $user_id = [];
                if($User){
                    foreach($User as $ukey => $uval){
                        $user_id[] = $uval->id;
                    }
                }
                $Levelwiseuser[$val->title]=$User;
            }
        }
        return [
                'success' => false,
                'data' => $Levelwiseuser
            ];

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreLevelsRequest $request)
    {
        $level = Levels::create($request->validated());
        return response()->json($level);
    }

    /**
     * Display the specified resource.
     */
    public function show(Levels $level)
    {
        return response()->json($level);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Levels $levels)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateLevelsRequest $request, Levels $level)
    {
        $level->update($request->all());
        return response()->json($level);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Levels $level)
    {
        $level->delete();
        return response()->json(null, 204);
    }
}
