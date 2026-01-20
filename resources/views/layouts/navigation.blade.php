<nav class="bg-gray-900 text-white" x-data="{ open: false }">
  <div class="max-w-6xl mx-auto px-4">
    <div class="flex justify-between items-center h-16">

      {{-- ロゴ --}}
      <a href="/" class="font-bold hover:text-gray-300">
        大喜利パーク
      </a>

      {{-- PC / タブレット用メニュー --}}
      <div class="hidden md:flex items-center space-x-6">
        <a href="/" class="hover:text-gray-300">ホーム</a>
        <a href="/history" class="hover:text-gray-300">過去の結果</a>
        <a href="/rule" class="hover:text-gray-300">ルール</a>
        <a href="/dashboard" class="hover:text-gray-300">ダッシュボード</a>

        @auth
          <x-dropdown align="right" width="48">
            <x-slot name="trigger">
              <button class="inline-flex items-center px-3 py-2 text-sm font-medium rounded-md bg-white text-black hover:text-gray-700">
                {{ Auth::user()->name }}
                <svg class="ml-1 h-4 w-4 fill-current" viewBox="0 0 20 20">
                  <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                </svg>
              </button>
            </x-slot>

            <x-slot name="content">
              <x-dropdown-link :href="route('profile.edit')">
                Profile
              </x-dropdown-link>

              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <x-dropdown-link :href="route('logout')"
                  onclick="event.preventDefault(); this.closest('form').submit();">
                  Log Out
                </x-dropdown-link>
              </form>
            </x-slot>
          </x-dropdown>
        @else
          <a href="{{ route('login') }}" class="hover:text-gray-300">Log in</a>
          <a href="{{ route('register') }}" class="hover:text-gray-300">Register</a>
        @endauth
      </div>

      {{-- スマホ用ハンバーガー --}}
      <button
        @click="open = !open"
        class="md:hidden focus:outline-none"
        aria-label="menu"
      >
        ☰
      </button>
    </div>

    {{-- スマホ用メニュー --}}
    <div
      x-show="open"
      @click.outside="open = false"
      class="md:hidden bg-gray-900 px-4 pb-4 space-y-3"
    >
      <a href="/" class="block hover:text-gray-300">ホーム</a>
      <a href="/history" class="block hover:text-gray-300">過去の結果</a>
      <a href="/rule" class="block hover:text-gray-300">ルール</a>
      <a href="/dashboard" class="block hover:text-gray-300">ダッシュボード</a>

      @auth
        <a href="{{ route('profile.edit') }}" class="block hover:text-gray-300">
          プロフィール
        </a>
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button class="block w-full text-left hover:text-gray-300">
            ログアウト
          </button>
        </form>
      @else
        <a href="{{ route('login') }}" class="block hover:text-gray-300">Log in</a>
        <a href="{{ route('register') }}" class="block hover:text-gray-300">Register</a>
      @endauth
    </div>

  </div>
</nav>
