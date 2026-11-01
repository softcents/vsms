<x-filament-panels::page>
    <div class="space-y-6 max-w-5xl mx-auto">

        {{-- Ticket Header Card --}}
        <div class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-5 shadow-sm space-y-4">
            <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <div class="flex items-center gap-2 flex-wrap mb-1">
                        <span class="font-mono text-xs font-bold px-2.5 py-0.5 rounded-md bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-gray-700">
                            {{ $ticket->ticket_number }}
                        </span>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-bold {{ $this->getStatusBadgeClass($ticket->status?->value ?? 'open') }}">
                            {{ ucfirst(str_replace('_', ' ', $ticket->status?->value ?? 'open')) }}
                        </span>
                        <span class="px-2 py-0.5 rounded-full text-[11px] font-semibold {{ $this->getPriorityBadgeClass($ticket->priority?->value ?? 'medium') }}">
                            Priority: {{ ucfirst($ticket->priority?->value ?? 'medium') }}
                        </span>
                        <span class="px-2 py-0.5 rounded text-[11px] font-medium bg-blue-50 dark:bg-blue-950/60 text-blue-700 dark:text-blue-300 border border-blue-200 dark:border-blue-800">
                            Dept: {{ ucfirst($ticket->department) }}
                        </span>
                    </div>
                    <h2 class="text-xl font-bold text-gray-900 dark:text-gray-100">{{ $ticket->subject }}</h2>
                </div>

                {{-- Status Change Action Buttons --}}
                <div class="flex items-center gap-2 flex-wrap">
                    @if(in_array($ticket->status?->value, ['resolved', 'closed']))
                        <button wire:click="updateStatus('open')" type="button" class="px-3 py-1.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs shadow-sm transition-all">
                            Reopen Ticket
                        </button>
                    @else
                        @if($ticket->status?->value !== 'in_progress')
                            <button wire:click="updateStatus('in_progress')" type="button" class="px-3 py-1.5 rounded-xl bg-blue-50 hover:bg-blue-100 text-blue-700 dark:bg-blue-950/60 dark:text-blue-300 border border-blue-200 dark:border-blue-800 font-bold text-xs transition-all">
                                Mark In Progress
                            </button>
                        @endif
                        <button wire:click="updateStatus('resolved')" type="button" class="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-500 text-white font-bold text-xs shadow-sm transition-all">
                            Mark Resolved
                        </button>
                        <button wire:click="updateStatus('closed')" type="button" class="px-3 py-1.5 rounded-xl bg-gray-100 hover:bg-gray-200 text-gray-700 dark:bg-gray-800 dark:text-gray-300 font-bold text-xs transition-all">
                            Close Ticket
                        </button>
                    @endif
                </div>
            </div>

            {{-- Participant Meta Row --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-3 border-t border-gray-100 dark:border-gray-800 text-xs">
                <div>
                    <span class="text-gray-400 block text-[11px]">Author / Requester</span>
                    <span class="font-bold text-gray-800 dark:text-gray-200">{{ $ticket->user?->name ?? 'User' }}</span>
                    <span class="text-[10px] text-gray-500 block">({{ $ticket->user?->email ?? '-' }} &bull; {{ $ticket->user?->phone ?? '-' }})</span>
                </div>
                <div>
                    <span class="text-gray-400 block text-[11px]">Assigned Resolver</span>
                    <span class="font-bold text-gray-800 dark:text-gray-200">{{ $ticket->assignedTo?->name ?? 'Super Admin' }}</span>
                    <span class="text-[10px] text-gray-500 block">{{ $ticket->assignedTo?->isSp() ? 'Service Provider (Reseller)' : ($ticket->assignedTo?->isAdmin() ? 'Super Admin' : 'Staff') }}</span>
                </div>
                <div>
                    <span class="text-gray-400 block text-[11px]">Opened & Activity</span>
                    <span class="text-gray-700 dark:text-gray-300">{{ $ticket->created_at->format('d M Y, h:i A') }}</span>
                    <span class="text-[10px] text-gray-500 block">Last reply {{ $ticket->last_reply_at ? $ticket->last_reply_at->diffForHumans() : $ticket->created_at->diffForHumans() }}</span>
                </div>
            </div>
        </div>

        {{-- Conversation Thread --}}
        <div class="space-y-4">
            <h3 class="text-sm font-bold uppercase tracking-wider text-gray-500 flex items-center gap-2">
                <svg class="w-4 h-4 text-primary-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                Conversation History ({{ $ticket->messages->count() }} {{ \Illuminate\Support\Str::plural('Message', $ticket->messages->count()) }})
            </h3>

            @foreach($ticket->messages as $msg)
                @php
                    $isAuthor = $msg->user_id === auth()->id();
                    $sender = $msg->user;
                    $roleLabel = $sender?->isAdmin() ? 'Super Admin Support' : ($sender?->isSp() ? 'Reseller / Service Provider' : 'Customer');
                    $roleBadgeClass = $sender?->isAdmin() ? 'bg-red-50 text-red-700 dark:bg-red-950/60 dark:text-red-300 border-red-200 dark:border-red-800' : ($sender?->isSp() ? 'bg-amber-50 text-amber-700 dark:bg-amber-950/60 dark:text-amber-300 border-amber-200 dark:border-amber-800' : 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/60 dark:text-emerald-300 border-emerald-200 dark:border-emerald-800');
                @endphp
                <div class="rounded-2xl border p-4 sm:p-5 transition-all @if($isAuthor) bg-white dark:bg-gray-900 border-primary-500/30 shadow-sm @else bg-gray-50/80 dark:bg-gray-800/40 border-gray-200 dark:border-gray-800 @endif">
                    <div class="flex items-center justify-between gap-3 mb-3 pb-2.5 border-b border-gray-100 dark:border-gray-800 text-xs">
                        <div class="flex items-center gap-2.5">
                            <div class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-xs uppercase @if($sender?->isAdmin()) bg-rose-500 text-white @elseif($sender?->isSp()) bg-amber-500 text-white @else bg-emerald-600 text-white @endif">
                                {{ substr($sender?->name ?? 'U', 0, 1) }}
                            </div>
                            <div>
                                <span class="font-bold text-gray-900 dark:text-gray-100">
                                    {{ $sender?->name ?? 'User' }}
                                    @if($isAuthor)
                                        <span class="text-xs text-primary-600 font-semibold">(You)</span>
                                    @endif
                                </span>
                                <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold border ml-1.5 {{ $roleBadgeClass }}">
                                    {{ $roleLabel }}
                                </span>
                            </div>
                        </div>

                        <span class="text-gray-400 font-mono text-[11px]">
                            {{ $msg->created_at->format('d M Y, h:i A') }} ({{ $msg->created_at->diffForHumans() }})
                        </span>
                    </div>

                    {{-- Message Body --}}
                    <div class="text-sm text-gray-800 dark:text-gray-200 whitespace-pre-wrap leading-relaxed">
                        {{ $msg->message }}
                    </div>

                    {{-- Attachments if any --}}
                    @if(!empty($msg->attachments))
                        <div class="mt-3 pt-3 border-t border-gray-100 dark:border-gray-800/60 flex flex-wrap gap-2">
                            @foreach($msg->attachments as $file)
                                <a href="{{ Storage::url($file) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-gray-100 dark:bg-gray-800 text-xs text-primary-600 font-semibold hover:underline">
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.586a4 4 0 00-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13"/></svg>
                                    Attachment {{ $loop->iteration }}
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            @endforeach
        </div>

        {{-- Reply Form Card --}}
        @if(!in_array($ticket->status?->value, ['closed']))
            <div class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 p-5 shadow-sm space-y-4">
                <h3 class="text-base font-bold text-gray-900 dark:text-gray-100 flex items-center gap-2">
                    <svg class="w-5 h-5 text-primary-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/></svg>
                    Post a Reply
                </h3>

                <form wire:submit="sendReply" class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-600 dark:text-gray-400 mb-1">Your Response Message</label>
                        <textarea wire:model="reply_message" rows="4" placeholder="Type your reply here with full details..." required class="w-full text-sm rounded-xl border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100 focus:ring-primary-500 focus:border-primary-500"></textarea>
                        @error('reply_message') <span class="text-xs text-rose-500">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-2">
                        <div class="flex items-center gap-2">
                            <label class="text-xs font-semibold text-gray-500">After replying, set status to:</label>
                            <select wire:model="reply_status" class="text-xs rounded-lg py-1 px-2.5 border-gray-300 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 font-semibold">
                                <option value="answered">Answered</option>
                                <option value="in_progress">In Progress</option>
                                <option value="resolved">Resolved</option>
                            </select>
                        </div>

                        <button type="submit" class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-primary-600 hover:bg-primary-500 font-bold text-xs text-white shadow-md transition-all">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                            Submit Response
                        </button>
                    </div>
                </form>
            </div>
        @else
            <div class="rounded-xl bg-gray-50 dark:bg-gray-800/60 p-4 text-center text-xs text-gray-500 border border-gray-200 dark:border-gray-700">
                This ticket is marked as <strong>Closed</strong>. You can click <strong>Reopen Ticket</strong> above if you need further assistance.
            </div>
        @endif

    </div>
</x-filament-panels::page>
