<?php

namespace App\Http\Controllers;

use App\Actions\User\SendVerificationCodeForEmailChange;
use App\Actions\User\VerifyVerificationCodeForEmailChange;
use App\Http\Requests\UpdateImageRequest;
use App\Http\Requests\UpdatePasswordRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use App\Mail\StudentEmailVerificationMail;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function login()
    {
        return view('login');
    }

    public function doLogin(Request $request)
    {
        $validatedData = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (auth()->attempt($validatedData)) {
            if (auth()->user()->role == 'admin') {

                return redirect()->route('admin.index');
            } else if (auth()->user()->role == 'staff') {

                return redirect()->route('staff.dashboard');
            } else {
                // if(!auth()->user()->is_email_verified){
                //     // dd('Email Not verified');
                // return redirect()->route('emailNotVerify');
                //     return view('email_not_verify');
                // }
                $user = auth()->user();
                return redirect()->route('student.dashboard');
            }
        }
        return redirect()->route('login')->with(['err' => 'Invalid Credentials']);
    }

    public function register()
    {
        return view('register');
    }

    public function doRegister(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $user = User::create([
            'email' => $request->input('email'),
            'password' => Hash::make($request->input('password')),
        ]);
        return view('login');
    }

    public function logout()
    {
        auth()->logout();
        return redirect()->route('login');
    }

    public function emailVerify()
    {
        $user = User::where('email_verification_code', request('code'))->first();
        echo (request('code'));
        if ($user) {
            $user->is_email_verified = true;
            $user->email_verified_at = now();
            $user->save();
            return redirect('login');
        } else {
            dd('no found');
        }
    }

    public function emailNotVerify()
    {
        $email = auth()->user()->email;

        return view('email_not_verify')->with(['email' => $email]);
    }

    public function emailVerificationResend()
    {
        $user = auth()->user();
        Mail::to('student@gmail.com')->send(new StudentEmailVerificationMail($user));
        return redirect()->route('login');
    }

    public function  uploadImage(UpdateImageRequest $request, string $id)
    {
        $newImageName = time() . '.' . $request->image->extension();
        $request->image->move(public_path('profiles'), $newImageName);
        $user = User::find($id);
        $user->update(['profile_path' => "profiles/".$newImageName]);

        return redirect()->back()->with('imageSucessMsg', 'Updated sucessfull');
    }

    public function changePassword(UpdatePasswordRequest $request) {
        $oldPassword = $request->input('oldPassword');
        $newPassword = $request->input('newPassword');
        $user = auth()->user();

        $user->password = Hash::make($newPassword);
        $user->save();

        return response()->json(['data' => 'Password Successfully changed.', 'oldPassword' => $oldPassword, 'newPassword' => $newPassword]);

    }

    
    public function sendVerificationCodeForEmailChange (
        Request $request,
        SendVerificationCodeForEmailChange $sendVerificationCodeForEmailChange
    )
    {
        $validatedData = $request->validate([
            'newEmail' => ['required', 'email'],
        ]);
        $result = $sendVerificationCodeForEmailChange->execute($validatedData);
        
        return $result;
    }
    
    public function verifyVerificationCodeForEmailChange(
        Request $request, 
        VerifyVerificationCodeForEmailChange $verifyVerificationCodeForEmailChange
    ) {
        $validatedData = $request->validate([
            'code' => ['required', 'digits:6'],
        ]);

        $result = $verifyVerificationCodeForEmailChange->execute($validatedData);
        
        return $result;
    }

    // TEST
    public function userTest()
    {
        // ('male' and 'morning') or 'c' 
        $data = DB::table('students')
            ->select('students.id','students.fullName')
            ->where('students.gender','male')
            ->where('students.shift','Morning')
            ->orWhere('code','c')->get();
        $data = DB::table('students')
            ->select('students.id','students.fullName')
            ->where('students.code','c')
            ->orWhere(function($query){
                $query->where('students.gender','male')
                ->where('students.shift','Morning');
            })->get();

        // join with column of joined table
        $data = DB::table('students')
            ->select('students.id','students.fullName', 'users.email')
            ->join('users', 'students.user_id', '=', 'users.id')
            ->where('students.gender','male')
            ->where('students.shift','Morning')
            ->orWhere('code','c')
            ->get();
        
        // join with column of joined table
        $data = DB::table('students')
            ->select('students.id','students.fullName', 'users.email','documents.image_path')
            ->join('users', 'students.user_id', '=', 'users.id')
            ->join('documents','users.id', '=', 'documents.user_id')
            ->get();
    
        return response()->json(['data' => $data]);
        return view('test')->with('data', $data);
    }
}
