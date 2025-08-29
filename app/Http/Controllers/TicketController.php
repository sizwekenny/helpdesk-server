namespace App\Http\Controllers;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Http\Request;

class TicketController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();

        if ($user->role === 'Admin') {
            return Ticket::with(['customer:id,name','technician:id,name'])
                ->orderBy('created_at','desc')->get();
        }
        if ($user->role === 'Technician') {
            return Ticket::with('customer:id,name')
                ->where('assigned_technician_id', $user->id)
                ->orderBy('created_at','desc')->get();
        }
        // Customer
        return Ticket::with('technician:id,name')
            ->where('customer_id', $user->id)
            ->orderBy('created_at','desc')->get();
    }

    public function store(Request $request)
    {
        $user = $request->user();
        // only customers create tickets (you can loosen this if needed)
        if ($user->role !== 'Customer') {
            return response()->json(['message'=>'Only customers can create tickets'], 403);
        }

        $data = $request->validate([
            'address' => ['required','string','max:255'],
            'contact' => ['required','string','max:255'],
            'description' => ['required','string'],
        ]);

        $ticket = Ticket::create([
            'customer_id' => $user->id,
            'address' => $data['address'],
            'contact' => $data['contact'],
            'description' => $data['description'],
        ]);

        return response()->json($ticket, 201);
    }

    public function assign(Request $request, Ticket $ticket)
    {
        if ($request->user()->role !== 'Admin') {
            return response()->json(['message'=>'Forbidden'], 403);
        }

        $data = $request->validate([
            'technician_id' => ['required','integer','exists:users,id']
        ]);

        $tech = User::find($data['technician_id']);
        if (!$tech || $tech->role !== 'Technician') {
            return response()->json(['message'=>'User is not a technician'], 422);
        }

        $ticket->update([
            'assigned_technician_id' => $tech->id,
            'status' => 'Assigned'
        ]);

        return response()->json($ticket);
    }

    public function complete(Request $request, Ticket $ticket)
    {
        if ($request->user()->role !== 'Technician') {
            return response()->json(['message'=>'Forbidden'], 403);
        }
        if ($ticket->assigned_technician_id !== $request->user()->id) {
            return response()->json(['message'=>'Not your ticket'], 403);
        }

        $ticket->update(['status' => 'Completed']);

        return response()->json($ticket);
    }
}
