<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Pion\Laravel\ChunkUpload\Handler\ResumableJSUploadHandler;
use Pion\Laravel\ChunkUpload\Receiver\FileReceiver;

Route::get('/', function () {
    return view('upload');
});

// Route::post('/upload',function(Request $request){
//     $reciver = new FileReceiver($request->file,$request, ResumableJSUploadHandler::class);
//     $save = $reciver->receive();
//     if($save->isFinished()){
//         $file = $save->getFile();
//         $newFileName = $file->hasName();
//         dd($newFileName);
//     }
//     $handler = $save->handler();
//     return response()->json(['progress'=>$handler->getPercentageDone()]);
// });

Route::post('/upload', function (Request $request) {

    $receiver = new FileReceiver("file", $request, ResumableJSUploadHandler::class);

    if (!$receiver->isUploaded()) {
        return response()->json(['error' => 'No file received'], 400);
    }

    $save = $receiver->receive();

    // When upload is complete
    if ($save->isFinished()) {

        $file = $save->getFile();

        // Generate new filename
        $newFileName = uniqid() . "." . $file->getClientOriginalExtension();

        // Move to storage
        $file->move(public_path('uploads/videos/'), $newFileName);

        return response()->json([
            'finished' => true,
            'filename' => $newFileName
        ]);
    }

    // In-progress
    $handler = $save->handler();

    return response()->json([
        'finished' => false,
        'progress' => $handler->getPercentageDone(),
    ]);
});