public function login(Request $request)
{

$user = User::where(
'email',$request->email
)->first();


if(!$user)
return "invalid";


$token=$user
->createToken('token')
->plainTextToken;


return [
'token'=>$token
];

}