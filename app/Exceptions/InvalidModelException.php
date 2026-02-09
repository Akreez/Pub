<?php

namespace App\Exceptions;

use App\Traits\ResponseTrait;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Illuminate\Support\Facades\Log;
use Exception;

class InvalidModelException extends Exception{
    
    public function __construct(protected NotFoundHttpException $ex, protected Request $request){
        $message = $this->buildMessage($request);
        parent:: __construct($message, 404, $ex);
    }

    public function render(Request $request){
        return $this->sendError("Végrehajtási hiba", [$this->getMessage()], 404);
    }

    public function report(){
        Log::warning( "Adatbázis hiba", [
 
        "message" => $this->debugMessage,
        "user" => $this->request->user()?->name,
        "action" => $this->getFriendlyMethodName(),
        "url" => $this->request->fullUrl(),
        "ip" => $this->request->ip()
        ]);
    }

    public function buildMessage(Request $request){
        
        $route = $request->route();
        $modelName = collect($route->parameterNames())->first();
        $value = collect($route->parameters())->first();
        $this->debugMessage = "HIÁNYZO REKORD A(Z) {$modelName} TÁBLÁBAN, A(Z) 'id'={$value} FELTÉTELLEL";
        $safeMessage = "ADATMŰVELETI HIBA, ELLENŐRIZZE AZ ADATOKAT";

        return config("app.debug") ? this->debugMessage : $safeMessage;
    }
}
