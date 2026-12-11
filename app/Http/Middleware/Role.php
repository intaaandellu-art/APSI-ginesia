<?php
namespace App\Http\Middleware;
use Closure; use Illuminate\Http\Request;
class Role { function handle(Request $r, Closure $next, ...$roles) {
  abort_unless($r->user() && in_array($r->user()->peran, $roles), 403); return $next($r); } }
