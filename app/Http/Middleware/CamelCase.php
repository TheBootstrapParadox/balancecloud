<?php

namespace App\Http\Middleware;

use Closure;

class CamelCase
{
    public function handle($request, Closure $next)
    {
        $request->replace($this->decamelize($request->all()));
        $response = $next($request);
        // getContent(): Passport returns plain Symfony responses, which have no content().
        $content = json_decode($response->getContent(), TRUE);
        if ($content != null && is_array($content)) {
            $content = $this->makeCamelCase($content);
            $response->setContent(json_encode($content));
        }
        return $response;
    }

    // https://gist.github.com/goldsky/3372487
    private function deCamelize($arg) {
        $underscoreArray = !empty($arrayHolder) ? $arrayHolder : array();
        foreach ($arg as $key => $val) {
            $newKey = preg_replace('/[A-Z]/', '_$0', $key);
            $newKey = strtolower($newKey);
            $newKey = ltrim($newKey, '_');
            if (!is_array($val)) {
                $underscoreArray[$newKey] = $val;
            } else {
                $underscoreArray[$newKey] = [];
                $underscoreArray[$newKey] = $this->deCamelize($val, $underscoreArray[$newKey]);
            }
        }
        return $underscoreArray;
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
