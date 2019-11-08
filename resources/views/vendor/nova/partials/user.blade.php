<dropdown-trigger class="h-9 flex items-center" slot-scope="{toggle}" :handle-click="toggle">
    @isset($user->email)
        <img
            src="https://secure.gravatar.com/avatar/{{ md5($user->email) }}?size=512"
            class="rounded-full w-8 h-8 mr-3"
            alt="{{ $user->name ?? $user->email ?? __('Admin User') }}"
        />
    @endisset

    <span class="text-90">
        {{ $user->name ?? $user->email ?? __('Admin User') }}
    </span>
</dropdown-trigger>

<dropdown-menu slot="menu" width="200" direction="rtl">
    <ul class="list-reset">
        <li>
            <form action="{{ route('logout') }}" method="POST">
                <input type="hidden" name="_token" value="{{ csrf_token() }}">
                <button type="submit" class="block no-underline text-90 hover:bg-30 p-3">
                    {{ __('Logout') }}
                </button>
            </form>
        </li>
    </ul>
</dropdown-menu>
