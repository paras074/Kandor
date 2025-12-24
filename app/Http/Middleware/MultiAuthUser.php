<?php



namespace App\Http\Middleware;



use Closure;

use Illuminate\Http\Request;

use Auth;

class MultiAuthUser

{

    /**

     * Handle an incoming request.

     *

     * @param  \Illuminate\Http\Request  $request

     * @param  \Closure  $next

     * @return mixed

     */

    public function handle(Request $request, Closure $next, $userType)

    {

        if(auth()->user()->roles == $userType){
            return $next($request);
        }
       
        return redirect('/');
       // return response()->json(['You do not have permission to access for this page.']);
      // return $next($request);

    }

}

