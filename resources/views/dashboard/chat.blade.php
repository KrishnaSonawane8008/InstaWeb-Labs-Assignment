<div class="flex h-[60px] shrink-0 items-center border-b border-gray-200 bg-white px-[25px] font-bold">
    {{ $activeConversation?->title ?? 'New Chat' }}
</div>

<div class="flex flex-1 flex-col items-center overflow-y-auto p-[30px]" id="chat-content">

    @if ($activeConversation)

        <div class="flex w-full max-w-[800px] flex-col gap-5">

            @foreach ($messages as $message)

            <div class="w-full flex flex-row 
                {{ $message['role'] === 'user'
                        ? 'justify-end'
                        : 'justify-start' }}
            ">
                <div class="
                    flex w-fit max-w-[50%] rounded-xl py-[0.5rem] px-[0.8rem]
                    {{ $message['role'] === 'user'
                        ? ' bg-blue-600 text-white'
                        : ' border-gray-200 border bg-white' }}
                ">
                    {{ $message['content'] }}
                </div>
            </div>

            @endforeach

        </div>

    @else

        <div class="m-auto max-w-[550px] text-center">

            <h1 class="mb-[10px] text-[30px] font-bold">
                Welcome, {{ auth()->user()->name }}!
            </h1>

            <p class="text-gray-500">
                What kind of website would you like to build today?
            </p>

            <p class="text-gray-500">
                Describe your business, and I'll help you turn it into a website.
            </p>

        </div>

    @endif

</div>

<div class="shrink-0 border-t border-gray-200 bg-white px-[25px] py-[18px]">

    <form
        class="mx-auto flex max-w-[800px] gap-[10px]"
        action="{{ route('chats.message') }}"
        method="POST"
    >
        @csrf

        <textarea
            class="flex-1 resize-none rounded-[9px] border border-gray-300 p-[13px] text-sm outline-none focus:border-blue-600"
            name="message"
            placeholder="Describe the website you want to build..."
            rows="1"
            required
        ></textarea>

        @if ($activeConversation)
            <input
                type="hidden"
                name="conversation_id"
                value="{{ $activeConversation->id }}"
            >
        @endif

        <button
            class="cursor-pointer rounded-[9px] bg-blue-600 px-[22px] text-white transition-colors hover:bg-blue-700"
            type="submit"
        >
            Send
        </button>

    </form>

</div>