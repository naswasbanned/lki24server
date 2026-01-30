<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\GameVersion;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Validator;
use ZipArchive;

class GameVersionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, $slug)
    {

        $validator = Validator::make($request->all(), [
            'zipfile' => 'required',
            'thumbnail' => 'required',
            'token' => 'required'
        ]);

        $file = $request->zipfile;
        $zip = new ZipArchive();
        if($zip->open($file) === TRUE ){
            $game = Game::where('slug', $slug)->first();
            $version = 'v' . $game->versions->count()+1;
            $path = 'storage/games/' . $slug . '/' . $version; 
            

            if($request->hasFile('thumbnail')){
                $thumbnail = $request->file('thumbnail');
                $thumbnail->move($path, $thumbnail->getClientOriginalName());
            }

            $zip->extractTo($path);
            $zip->close();

            $gameVersion = GameVersion::create([
                'game_id' => $game->id,
                'version' => $version,
                'storage_path' => $path
            ]);

            return response()->json([
                'status' => 'success'
            ]);

        }
    }

    /**
     * Display the specified resource.
     */
    public function show($slug)
    {
        $version = Game::where('slug', $slug)->first();
        dd($version->versions);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, GameVersion $gameVersion)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(GameVersion $gameVersion)
    {
        //
    }
}
