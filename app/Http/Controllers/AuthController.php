<?php
  
namespace App\Http\Controllers;
  
use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\StoreUserRequest;
use App\Models\Member;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;

class AuthController extends Controller
{
    public function index()
    {
        try {
            $user = auth::user();

            if ($user) {
                if ($user->id) {
                    return redirect('/dashboard');
                }else{
                    return view('auth.login');
                }
            }
        } catch (\Exception $e) {
            return view('auth.login');
        }
        return view('auth.login');
    }
 
    /**
     * Register a User.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    /**public function register(StoreUserRequest $request)
    {
        try {
            $user = new User;
            $user->name = $request->name;
            $user->email = $request->email;
            $user->password = bcrypt($request->password);
            $user->save();
     
            return response()->json($user, 201);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Failed to create user'], 500);
        }
    }*/
  
  
    /**
     * Get a JWT via given credentials.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function login(LoginRequest $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $credentials = $request->only(['email', 'password']);
    
        if (auth::attempt($credentials)) {
            $token = Auth::guard('api')->attempt($credentials);
            // $requse
            return response()->json([
                'success' => true,
                'message' =>'Login Berhasil',
                'user' =>Auth::user()->id,
                'token' => $token
            ]);
        }

        return response()->json([
            'success' => false,
            'message' =>'email atau password salah'
        ]);
    }
  
    /**
     * Get the authenticated User.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function me()
    {
        return response()->json(auth::user());
    }
  
    /**
     * Log the user out (Invalidate the token).
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function logout()
    {
        Session::flush();
        return redirect('/login');
    }
  
    /**
     * Refresh a token.
     *
     * @return \Illuminate\Http\JsonResponse
     */
    public function refresh()
    {
        return $this->respondWithToken(auth::refresh());
    }
  
    /**
     * Get the token array structure.
     *
     * @param  string $token
     *
     * @return \Illuminate\Http\JsonResponse
     */
    protected function respondWithToken($token)
    {
        return response()->json([
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth::factory()->getTTL() * 60
        ]);
    }


    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_member' => 'required',
            'provinsi' => 'required',
            'kabupaten' => 'required',
            'kecamatan' => 'required',
            'detail_alamat' => 'required',
            'no_hp' => 'required',
            'email' => 'required|email',
            'password' => 'required|same:konfirmasi_password',
            'konfirmasi_password' => 'required|same:password',
        ]);

        if ($validator->fails()) {
            return response()->json(
                $validator->errors(),
                422
            );
        }

        $input = $request->all();
        $input['password'] = bcrypt($request->input('password'));
        unset($input['konfirmasi_password']);
        $Member = Member::create($input);

       return response()->json([
            'data' => $Member
       ]);
    }
    public function login_member()
    {
       return view('auth.login_member');
    }

    public function login_member_action(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($validator->fails()) {
              Session::flash('errors', $validator->errors()->toArray());
              return redirect('/login_member');
        }

        $member = Member::where('email', $request->email)->first();
        if ($member) {
            if(Hash::check($request->password, $member->password)) {
                $request->session()->regenerate();
                Session::flash('success', "SUKSES AJA DULU");
                return redirect('/login_member');
            }else{
                Session::flash('failed', "Password Salah");
                return redirect('/login_member');
            }
        }else{
            Session::flash('failed', "Email tidak di temukan");
                return redirect('/login_member');
        }
    }

    public function register_member()
    {
       return view('auth.register_member');
    }

    public function register_member_action(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_member' => 'required',
            'provinsi' => 'required',
            'kabupaten' => 'required',
            'kecamatan' => 'required',
            'detail_alamat' => 'required',
            'no_hp' => 'required',
            'email' => 'required|email',
            'password' => 'required|same:konfirmasi_password',
            'konfirmasi_password' => 'required|same:password',
        ]);

        if ($validator->fails()) {
            Session::flash('errors', $validator->errors()->toArray());
            return redirect('/register_member');
        }

        $input = $request->all();
        $input['password'] = bcrypt($request->input('password'));
        unset($input['konfirmasi_password']);
        $Member = Member::create($input);
        Session::flash('success', "Account successfully created!");


        return redirect('/login_member');
    }

    public function logout_member()
    {
        Session::flush();
        return redirect('/login_member');
    }
}