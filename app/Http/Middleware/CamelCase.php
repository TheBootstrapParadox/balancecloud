<?php

namespace App\Http\Middleware;

use Closure;

class CamelCase
{
    public function handle($request, Closure $next)
    {
        $response = $next($request);
        $content = json_decode($response->content(), TRUE);
        if ($content != null) {
            $content = $this->makeCamelCase($content);
            $response->setContent(json_encode($content));
        }
        return $response;
    }

    // This function has been modified so if the first letter
    // is capitalized, it remains capitalized
    private function makeCamelCase($arg) {
        $new_array = [];
        foreach($arg as $key=>$value) {
            if (is_array($value)) {
                $value = $this->makeCamelCase($value);
            }
            $new_key = implode('', array_map('ucfirst', explode('_', $key)));
            if (substr($new_key,0,1) !== substr($key,0,1)) {
                $new_key = lcfirst($new_key);
            }
            $new_array[$new_key] = $value;
        }
        return $new_array;
    }
}
