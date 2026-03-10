Route::get('/debug-request', function (Illuminate\Http\Request $req) {
    return [
        'is_api' => $req->is('api/*'),
        'expects_json' => $req->expectsJson(),
        'accept_header' => $req->header('Accept'),
        'is_json' => $req->isJson(),
        'wants_json' => $req->wantsJson(),
        'is_authenticated' => auth()->check(),
        'user_id' => auth()->id(),
        'url' => $req->url(),
        'path' => $req->path(),
    ];
});
