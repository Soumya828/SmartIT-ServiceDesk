<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Ticket;
use App\Models\TicketStatus;
use App\Models\User;
use Illuminate\Http\Request;

class CustomerPortalController extends Controller
{
    public function landing(Company $company)
    {
        return view('portal.landing', [
            'company' => $company,
            'openTickets' => Ticket::where('company_id', $company->id)->whereHas('status', fn ($query) => $query->where('is_closed', false))->count(),
            'assetCount' => $company->assets()->count(),
        ]);
    }

    public function storeTicket(Request $request, Company $company)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'description' => 'required|string',
        ]);

        $user = User::firstOrCreate(
            ['email' => $data['email'], 'company_id' => $company->id],
            ['name' => $data['name'], 'password' => bcrypt(str()->random(16)), 'is_active' => true]
        );

        $defaultStatusId = Ticket::withoutGlobalScopes()
            ->whereHas('status', fn ($query) => $query->where('name', 'New'))
            ->value('status_id')
            ?? Ticket::withoutGlobalScopes()->value('status_id');

        $ticket = Ticket::create([
            'ticket_number' => 'PRT-' . now()->format('YmdHis') . '-' . rand(100, 999),
            'subject' => $data['subject'],
            'description' => $data['description'],
            'requester_id' => $user->id,
            'company_id' => $company->id,
            'status_id' => $defaultStatusId ?? 1,
            'created_by' => $user->id,
            'updated_by' => $user->id,
        ]);

        return redirect()->route('portal.landing', $company->slug)->with('success', 'Your ticket has been submitted.');
    }
}
