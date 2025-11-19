use App\Http\Controllers\Api\RegisterDeviceController;
use App\Http\Controllers\PresenceController;

Route::post('/register-device', [RegisterDeviceController::class, 'register']);
Route::middleware('verify.device')->get('/presence', [PresenceController::class, 'record']);
