namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        if ($request->user()->role !== 'Admin') {
            return response()->json(['message'=>'Forbidden'], 403);
        }
        return User::orderBy('created_at','desc')->get();
    }

    public function store(Request $request)
    {
        if ($request->user()->role !== 'Admin') {
            return response()->json(['message'=>'Forbidden'], 403);
        }

        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'email'=> ['required','email','max:255','unique:users,email'],
            'password' => ['required','string','min:6'],
            'role' => ['required', Rule::in(['Admin','Customer','Technician'])],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email'=> $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
        ]);

        return response()->json($user, 201);
    }
}
