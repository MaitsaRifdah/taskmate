<?php
namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Kreait\Firebase\Contract\Auth as FirebaseAuth;

class FirebaseAuthController extends Controller
{
    public function __construct(
        private FirebaseAuth $auth
    ) {}

    public function login(Request $request)
    {
        $request->validate([
            'id_token' => ['required', 'string'],
        ]);

        try {
            // 1. Verifikasi token dari Firebase
            $verifiedToken = $this->auth->verifyIdToken(
                $request->input('id_token')
            );

            // 2. Ambil UID Firebase
            $uid = $verifiedToken->claims()->get('sub');

            // 3. Ambil informasi pengguna Firebase
            $firebaseUser = $this->auth->getUser($uid);

            $email = $firebaseUser->email;

            // Pastikan email tersedia dan sudah diverifikasi
            if (! $email || ! $firebaseUser->emailVerified) {
                return response()->json([
                    'message' => 'Email Google belum diverifikasi.'
                ], 403);
            }

            // 4. Cari pengguna berdasarkan Firebase UID atau email
            $userByUid = User::where('firebase_uid', $uid)->first();

            $userByEmail = User::where('email', $email)->first();

            // Cegah UID berbeda mengambil akun yang sudah terhubung
            if (
                $userByEmail &&
                $userByEmail->firebase_uid &&
                $userByEmail->firebase_uid !== $uid
            ) {
                return response()->json([
                    'message' => 'Akun email sudah terhubung dengan akun Google lain.'
                ], 409);
            }

            $user = $userByUid ?? $userByEmail;

            // 5. Jika belum ada, buat pengguna baru
            if (! $user) {
                $user = new User();

                $user->password = Str::random(64);
            }

            // 6. Simpan informasi pengguna ke tabel users
            $user->forceFill([
                'name' => $firebaseUser->displayName
                    ?: explode('@', $email)[0],
                'email' => $email,
                'firebase_uid' => $uid,
                'email_verified_at' => $user->email_verified_at ?? now(),
            ]);

            $user->save();

            // 7. Login menggunakan sistem autentikasi Laravel
            Auth::login($user);

            $request->session()->regenerate();

            // 8. Kirim alamat dashboard ke JavaScript
            return response()->json([
                'success' => true,
                'message' => 'Login Google berhasil.',
                'redirect' => route('dashboard'),
            ]);

        } catch (\Throwable $e) {

            Log::error('Firebase Google Login Error: '.$e->getMessage());

            return response()->json([
                'message' => 'Login Google gagal. Silakan coba kembali.'
            ], 401);
        }
    }
}
