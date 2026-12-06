<aside class="flex w-[210px] min-w-[210px] flex-col border-r border-gray-200 bg-white px-3 py-5 min-[651px]:w-[280px] min-[651px]:min-w-[280px]">

    <button
        class="w-full cursor-pointer rounded-lg border border-gray-300 bg-white p-3 text-left text-sm text-gray-900 hover:bg-gray-100"
        type="button"
        onclick="startNewChat()"
    >
        + New Chat
    </button>

    <div class="mb-[10px] ml-[10px] mt-[25px] text-xs font-bold uppercase text-gray-500">
        Your Projects
    </div>

    <div class="min-h-0 flex-1 overflow-y-auto">

        @forelse ($conversations as $conversation)

            <div class="
                mb-1 flex items-center gap-2 rounded-[7px] p-[10px] text-sm text-gray-700 hover:bg-gray-100
                {{ $activeConversation?->id === $conversation->id ? 'bg-gray-200' : '' }}
            ">

                <a
                    href="{{ route('dashboard', ['chat' => $conversation->id]) }}"
                    class="flex-1 overflow-hidden text-ellipsis whitespace-nowrap text-inherit no-underline"
                >
                    {{ $conversation->title }}
                </a>

                <div class="flex gap-1">

                    <button
                        class="cursor-pointer rounded px-[5px] py-[3px] text-gray-500 hover:bg-gray-300 hover:text-gray-900"
                        type="button"
                        onclick="showRenameForm({{ $conversation->id }})"
                        title="Rename"
                    >
                        ✎
                    </button>

                    <form
                        action="{{ route('chats.delete', $conversation->id) }}"
                        method="POST"
                        onsubmit="return confirm('Delete this conversation?')"
                    >
                        @csrf
                        @method('DELETE')

                        <button
                            class="cursor-pointer rounded px-[5px] py-[3px] text-gray-500 hover:bg-gray-300 hover:text-gray-900"
                            type="submit"
                            title="Delete"
                        >
                            ×
                        </button>
                    </form>

                </div>

            </div>

            <form
                id="rename-form-{{ $conversation->id }}"
                action="{{ route('chats.rename', $conversation->id) }}"
                method="POST"
                class="hidden px-[10px] pb-3 pt-[5px]"
            >
                @csrf
                @method('PATCH')

                <input
                    class="mb-[10px] w-full rounded-md border border-gray-300 p-[9px]"
                    type="text"
                    name="title"
                    value="{{ $conversation->title }}"
                    maxlength="255"
                    required
                >

                <button
                    class="cursor-pointer rounded-md border-none bg-blue-600 px-3 py-2 text-white"
                    type="submit"
                >
                    Save
                </button>
            </form>

        @empty

            <p class="p-[10px] text-[13px] text-gray-400">
                No projects yet. Start a new chat!
            </p>

        @endforelse

    </div>

</aside>

<script>
    function startNewChat() {
        window.location.href = "{{ route('dashboard') }}";
    }

    function showRenameForm(id) {
        const form = document.getElementById('rename-form-' + id);

        form.style.display =
            form.style.display === 'none' ? 'block' : 'none';
    }
</script>