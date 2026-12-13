<?php

namespace App\Http\Controllers\Laundry;

use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ClientController extends Controller
{
    public function index()
    {
        $clients = Client::where('laundry_id', auth('laundry')->id())
            ->latest()->paginate(15);
        return view('laundry.clients.index', compact('clients'));
    }

    public function create()
    {
        return view('laundry.clients.create');
    }

    /**
     * Règles communes : le nom ou le téléphone suffit (comme lors de la
     * création d'une commande), le téléphone reste unique par blanchisserie.
     */
    private function rules(?int $ignoreId = null): array
    {
        $unique = Rule::unique('clients', 'phone')
            ->where(fn ($query) => $query->where('laundry_id', auth('laundry')->id()));

        if ($ignoreId) {
            $unique->ignore($ignoreId);
        }

        return [
            'name'    => 'nullable|required_without:phone|string|max:255',
            'phone'   => ['nullable', 'required_without:name', 'string', 'max:20', $unique],
            'email'   => 'nullable|email|max:255',
            'address' => 'nullable|string|max:255',
        ];
    }

    private function messages(): array
    {
        return [
            'name.required_without'  => 'الرجاء إدخال اسم العميل أو رقم الهاتف.',
            'phone.required_without' => 'الرجاء إدخال اسم العميل أو رقم الهاتف.',
            'phone.unique'           => 'هذا الهاتف موجود بالفعل.',
        ];
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->rules(), $this->messages());
        $data['name'] = $data['name'] ?? '';

        Client::create([
            ...$data,
            'laundry_id' => auth('laundry')->id(),
        ]);

        return redirect()->route('laundry.clients.index')
            ->with('success', 'تم إضافة العميل بنجاح.');
    }

    public function edit(int $id)
    {
        $client = Client::where('laundry_id', auth('laundry')->id())->findOrFail($id);
        return view('laundry.clients.edit', compact('client'));
    }

    public function update(Request $request, int $id)
    {
        $client = Client::where('laundry_id', auth('laundry')->id())->findOrFail($id);

        $data = $request->validate($this->rules($client->id), $this->messages());
        $data['name'] = $data['name'] ?? '';

        $client->update($data);

        return redirect()->route('laundry.clients.index')
            ->with('success', 'تم تحديث العميل بنجاح.');
    }

    public function destroy(int $id)
    {
        $client = Client::where('laundry_id', auth('laundry')->id())->findOrFail($id);

        if ($client->orders()->exists()) {
            return back()->withErrors([
                'client' => 'لا يمكن حذف العميل لأنه مرتبط بطلبات مسجلة.',
            ]);
        }

        $client->delete();

        return redirect()->route('laundry.clients.index')
            ->with('success', 'تم حذف العميل بنجاح.');
    }

    public function search(Request $request)
    {
        $query = $request->input('q');
        $clients = Client::where('laundry_id', auth('laundry')->id())
                         ->where(function ($q) use ($query) {
                             $q->where('name', 'LIKE', "%{$query}%")
                               ->orWhere('phone', 'LIKE', "%{$query}%");
                         })
                         ->limit(10)
                         ->get(['id', 'name', 'phone']);
        return response()->json($clients);
    }
}
