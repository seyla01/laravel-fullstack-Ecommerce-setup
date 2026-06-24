public function register(Request $request)
{

$user = User::create([
'name'=>$request->name,
'email'=>$request->email,
'password'=>Hash::make($request->password)
]);


$token=$user->createToken('token')->plainTextToken;


return response()->json([
'token'=>$token
]);

}