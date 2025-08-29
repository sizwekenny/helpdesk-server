use App\Http\Controllers\AuthController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Public
Route::post('/auth/register', [AuthController::class, 'register']); // customer signup
Route::post('/auth/login',    [AuthController::class, 'login']);

// Protected
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/auth/me', [AuthController::class, 'me']);
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // Users (admin only for list/create)
    Route::get('/users', [UserController::class, 'index']);
    Route::post('/users', [UserController::class, 'store']);

    // Tickets
    Route::get('/tickets', [TicketController::class, 'index']);     // role-aware listing
    Route::post('/tickets', [TicketController::class, 'store']);    // customers create
    Route::post('/tickets/{ticket}/assign', [TicketController::class, 'assign']); // admin assigns
    Route::post('/tickets/{ticket}/complete', [TicketController::class, 'complete']); // tech completes
});
