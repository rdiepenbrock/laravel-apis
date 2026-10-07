<?php

namespace App\Http\Controllers\API\V1;

use App\Http\Filters\V1\TicketFilter;
use App\Http\Requests\API\V1\ReplaceTicketRequest;
use App\Http\Requests\API\V1\StoreTicketRequest;
use App\Http\Requests\API\V1\UpdateTicketRequest;
use App\Http\Resources\V1\TicketResource;
use App\Models\Ticket;
use App\Policies\V1\TicketPolicy;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class AuthorTicketsController extends ApiController
{
    protected $policyClass = TicketPolicy::class;

    public function index(TicketFilter $filters, $author_id)
    {
        return TicketResource::collection(
            Ticket::where('user_id', $author_id)->filter($filters)->paginate()
        );
    }

    public function store(StoreTicketRequest $request, $author_id)
    {
        if ($this->isAble('store', Ticket::class)) {
            return new TicketResource(Ticket::create($request->mappedAttributes([
                'author' => 'user_id'
            ])));
        }

        return $this->error('Unauthorized to save', 403);
    }

    public function update(UpdateTicketRequest $request, $author_id, $ticket_id)
    {
        try {
            $ticket = Ticket::where('id', $ticket_id)
                ->where('user_id', $author_id)
                ->firstOrFail();

            if ($this->isAble('update', $ticket)) {
                $ticket->update($request->mappedAttributes());
                return new TicketResource($ticket);
            }

            return $this->error('Unauthorized to update', 403);
        } catch (ModelNotFoundException $exception) {
            return $this->ok('Ticket not found', [
                'error' => 'The provided ticket does not exist',
            ]);
        }
    }

    public function replace(ReplaceTicketRequest $request, $author_id, $ticket_id)
    {
        try {
            $ticket = Ticket::where('id', $ticket_id)
                ->where('user_id', $author_id)
                ->firstOrFail();

            if ($this->isAble('replace', $ticket)) {
                $ticket->update($request->mappedAttributes());
                return new TicketResource($ticket);
            }

            return $this->error('Unauthorized to replace', 403);
        } catch (ModelNotFoundException $exception) {
            return $this->ok('Ticket not found', [
                'error' => 'The provided ticket does not exist',
            ]);
        }
    }

    public function destroy($author_id, $ticket_id)
    {
        try {
            $ticket = Ticket::where('id', $ticket_id)
                ->where('user_id', $author_id)
                ->firstOrFail();

            if ($this->isAble('delete', $ticket)) {
                $ticket->delete();
                return $this->ok('Ticket deleted');
            }

            return $this->error('Unauthorized to delete', 403);
        } catch (ModelNotFoundException $exception) {
            return $this->ok('Ticket not found', [
                'error' => 'The provided ticket does not exist',
            ]);
        }
    }
}
