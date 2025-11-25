<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl leading-tight text-[#5A4631]">Study & Focus Hub</h2>
    </x-slot>

    <div class="min-h-[75vh] py-8 bg-[#FAF7F2]">
        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 grid grid-cols-1 lg:grid-cols-12 gap-6">

            {{-- SIDEBAR --}}
            <aside class="lg:col-span-3">
                @include('productivity._sidebar')
            </aside>

            {{-- MAIN CONTENT --}}
            <main class="lg:col-span-9 space-y-6">

                {{-- PROFILE HERO --}}
                <section class="rounded-2xl p-6 shadow-sm"
                    style="background: linear-gradient(120deg,#FFDACC 0%, #FAF7F2 60%);">
                    <div class="flex items-center gap-5">
                        <div class="w-20 h-20 rounded-full flex items-center justify-center text-2xl font-bold text-white"
                            style="background: linear-gradient(45deg,#F9A8D4,#93C5FD);">
                            {{ strtoupper(substr($profile['name'] ?? 'You',0,1)) }}
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold text-[#5A4631]">{{ $profile['name'] ?? 'Nama Mahasiswa' }}
                            </h3>
                            <p class="text-sm text-[#6B5A4A]">NPM: {{ $profile['npm'] ?? '-' }} • Kelas:
                                {{ $profile['kelas'] ?? '-' }}
                            </p>
                            <p class="text-sm text-[#6B5A4A]">Mata Kuliah: {{ $profile['mata_kuliah'] ?? '-' }}</p>
                        </div>
                        <div class="ml-auto text-sm text-[#6B5A4A]">
                            <span class="px-3 py-1 rounded-full bg-white/60 shadow-sm">Focus Mode</span>
                        </div>
                    </div>
                </section>

                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

                    {{-- LEFT: TODOS --}}
                    <div class="space-y-6">
                        <div class="bg-white rounded-2xl p-5 shadow">
                            <div class="flex items-center justify-between">
                                <h4 class="font-semibold text-lg text-[#5A4631]">To-Do</h4>
                                <p class="text-sm text-[#7B6A5A]">small wins • stay consistent</p>
                            </div>

                            <form action="{{ route('todo.store') }}" method="post" class="mt-4 flex gap-3">
                                @csrf
                                <input name="title" required placeholder="Add new small task..."
                                    class="flex-1 p-2 rounded-lg border border-gray-200 focus:ring-2 focus:ring-[#CFE8FF] bg-[#FFF]" />
                                <button
                                    class="px-3 py-1 rounded bg-[#6B4E3D] text-white hover:bg-[#5C4234] transition">Add</button>
                            </form>

                            <ul class="mt-4 space-y-3">
                                @forelse($todo as $todo)
                                <li
                                    class="flex items-start justify-between gap-4 p-3 rounded-lg border border-gray-100 bg-[#FFF]">
                                    <div class="flex items-start gap-3">
                                        <form action="{{ route('todo.toggle', $todo) }}" method="post">
                                            @csrf
                                            @method('patch')
                                            <button type="submit" class="mt-1 text-xl">
                                                @if($todo->is_done) ✅ @else ☐ @endif
                                            </button>
                                        </form>

                                        <div>
                                            <div
                                                class="font-medium text-[#5A4631] @if($todo->is_done) line-through text-gray-400 @endif">
                                                {{ $todo->title }}
                                            </div>
                                            @if($todo->notes)
                                            <div class="text-xs text-[#7B6A5A]">
                                                {{ \Illuminate\Support\Str::limit($todo->notes,80) }}
                                            </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="flex items-center gap-2">
                                        <form action="{{ route('todo.destroy', $todo) }}" method="post"
                                            onsubmit="return confirm('Delete task?')">
                                            @csrf
                                            @method('delete')
                                            <button class="text-sm text-red-500">Delete</button>
                                        </form>
                                    </div>
                                </li>
                                @empty
                                <li class="text-sm text-[#7B6A5A]">No tasks yet — add a small win.</li>
                                @endforelse
                            </ul>
                        </div>

                        {{-- PLAYLIST --}}
                        <div class="bg-white rounded-2xl p-5 shadow">
                            <div class="flex items-center justify-between">
                                <h4 class="font-semibold text-lg text-[#5A4631]">Study Playlist</h4>
                                <button onclick="document.getElementById('playlist-form').classList.toggle('hidden')"
                                    class="px-3 py-1 rounded bg-[#6B4E3D] text-white hover:bg-[#5C4234] transition">Add</button>
                            </div>

                            <div id="playlist-form" class="mt-4 hidden">
                                <form action="{{ route('playlists.store') }}" method="post" class="space-y-2">
                                    @csrf
                                    <input name="title" placeholder="Title" required
                                        class="w-full p-2 rounded border border-gray-200" />
                                    <select name="type" class="w-full p-2 rounded border border-gray-200">
                                        <option value="learning">Learning</option>
                                        <option value="music">Music</option>
                                    </select>
                                    <input name="url" placeholder="Full YouTube link or audio url" required
                                        class="w-full p-2 rounded border border-gray-200" />
                                    <textarea name="description" placeholder="Description (optional)"
                                        class="w-full p-2 rounded border border-gray-200"></textarea>
                                    <div class="flex gap-2">
                                        <button class="px-4 py-2 bg-[#93C5FD] text-white rounded">Save</button>
                                        <button type="button"
                                            onclick="document.getElementById('playlist-form').classList.add('hidden')"
                                            class="px-4 py-2 bg-gray-100 rounded">Cancel</button>
                                    </div>
                                </form>
                            </div>

                            <div class="mt-4 space-y-3">
                                @forelse($playlists as $p)
                                <div
                                    class="p-3 rounded-lg border border-gray-100 flex items-start justify-between bg-[#FFF]">
                                    <div>
                                        <div class="font-medium text-[#5A4631]">{{ $p->title }} <span
                                                class="text-xs text-[#7B6A5A]">({{ $p->type }})</span></div>
                                        <div class="text-xs text-[#7B6A5A]">{{ $p->description }}</div>
                                        <div class="mt-2 flex gap-2">
                                            <button onclick="playVideo('{{ $p->url }}')"
                                                class="px-3 py-1 bg-[#5EEAD4] text-[#1F2937] rounded">Play</button>
                                            <form action="{{ route('playlists.destroy', $p) }}" method="post"
                                                onsubmit="return confirm('Delete playlist item?')">
                                                @csrf
                                                @method('delete')
                                                <button
                                                    class="px-3 py-1 bg-[#FFDACC] text-[#5A4631] rounded">Delete</button>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="ml-4 text-xs text-[#7B6A5A]">{{ $p->created_at->diffForHumans() }}</div>
                                </div>
                                @empty
                                <div class="text-sm text-[#7B6A5A]">No playlist yet — add learning videos or calm music.
                                </div>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    {{-- RIGHT: PLAYER / POMODORO / QUOTE --}}
                    <div class="space-y-6">
                        {{-- PLAYER --}}
                        <div class="bg-white rounded-2xl p-5 shadow">
                            <h4 class="font-semibold text-[#5A4631]">Player</h4>
                            <div class="mt-3">
                                <div class="w-full aspect-w-16 aspect-h-9 overflow-hidden rounded-lg bg-black">
                                    <iframe id="player" src="" allow="autoplay; encrypted-media" allowfullscreen
                                        class="w-full h-48"></iframe>
                                </div>
                                <p class="text-xs text-[#7B6A5A] mt-2">Click play on a playlist item to load here.</p>
                            </div>
                        </div>

                        {{-- POMODORO --}}
                        <div class="bg-white rounded-2xl p-5 shadow">
                            <h4 class="font-semibold text-[#5A4631]">Pomodoro</h4>
                            <div class="mt-3 text-center">
                                <div id="timer" class="text-3xl font-mono text-[#5A4631]">25:00</div>
                                <div class="flex gap-2 justify-center mt-3">
                                    <button id="startBtn" class="px-3 py-1 rounded bg-[#5EEAD4]">Start</button>
                                    <button id="pauseBtn" class="px-3 py-1 rounded bg-[#FFDACC]">Pause</button>
                                    <button id="resetBtn" class="px-3 py-1 rounded bg-gray-100">Reset</button>
                                </div>
                            </div>
                        </div>

                        {{-- QUOTE --}}
                        <div class="bg-white rounded-2xl p-5 shadow">
                            <h4 class="font-semibold text-[#5A4631]">Quote</h4>
                            <div id="quote" class="mt-2 text-sm text-[#6B5A4A]"></div>
                            <div class="mt-3"><button onclick="randomQuote()"
                                    class="px-3 py-1 bg-[#FFECD1] text-[#5A4631] rounded hover:bg-[#C9B29C] transition">New
                                    Quote</button></div>
                        </div>
                    </div>

                </div>

            </main>
        </div>
    </div>

    {{-- Inline scripts: player, pomodoro, quotes --}}
    <script>
        function toEmbed(url) {
            try {
                const u = new URL(url);
                const hostname = u.hostname;

                // youtube.com/watch?v=...
                if (hostname.includes('youtube.com') && u.searchParams.get('v')) {
                    return `https://www.youtube.com/embed/${u.searchParams.get('v')}?autoplay=1`;
                }

                // youtu.be/ID?...
                if (hostname.includes('youtu.be')) {
                    const id = u.pathname.replace('/', '').split('?')[0];
                    return `https://www.youtube.com/embed/${id}?autoplay=1`;
                }
            } catch (e) {
                console.error(e);
            }
            return url;
        }


        function playVideo(url) {
            if (!url) return;
            document.getElementById('player').src = toEmbed(url);
        }

        // Pomodoro
        let defaultSec = 25 * 60;
        let sec = defaultSec;
        let timerInterval = null;

        function fmt(s) {
            const m = Math.floor(s / 60).toString().padStart(2, '0');
            const ss = (s % 60).toString().padStart(2, '0');
            return m + ':' + ss;
        }

        function render() {
            document.getElementById('timer').textContent = fmt(sec);
        }
        document.getElementById('startBtn').addEventListener('click', () => {
            if (timerInterval) return;
            timerInterval = setInterval(() => {
                if (sec > 0) {
                    sec--;
                    render();
                } else {
                    clearInterval(timerInterval);
                    timerInterval = null;
                    alert('Pomodoro finished!');
                }
            }, 1000);
        });
        document.getElementById('pauseBtn').addEventListener('click', () => {
            clearInterval(timerInterval);
            timerInterval = null;
        });
        document.getElementById('resetBtn').addEventListener('click', () => {
            clearInterval(timerInterval);
            timerInterval = null;
            sec = defaultSec;
            render();
        });
        render();

        // Quotes
        const quotes = [{
                en: "Small steps every day lead to big results.",
                id: "Langkah kecil setiap hari menghasilkan hasil yang besar."
            },
            {
                en: "Discipline is choosing between what you want now and what you want most.",
                id: "Disiplin adalah memilih antara apa yang kamu inginkan sekarang dan apa yang paling kamu inginkan."
            },
            {
                en: "Practice beats talent when talent doesn't practice.",
                id: "Latihan dapat mengalahkan bakat ketika bakat tidak dilatih."
            },
            {
                en: "The secret of getting ahead is getting started.",
                id: "Rahasia untuk maju adalah dengan memulai."
            },
            {
                en: "Consistency is better than intensity.",
                id: "Konsistensi lebih baik daripada intensitas."
            }
        ];

        function randomQuote() {
            const q = quotes[Math.floor(Math.random() * quotes.length)];

            document.getElementById('quote').innerHTML = `
        <p>"${q.en}"</p>
        <p class="text-xs text-gray-500 mt-1">— ${q.id}</p>
    `;
        }

        // Munculkan quote pertama saat page load
        randomQuote();
    </script>

    <style>
        /* Slight tweaks to enforce light pastel aesthetic even if OS dark mode active */
        :root {
            color-scheme: light;
        }

        html {
            background: #FAF7F2;
        }

        /* make sure aspect utility available if not using plugin */
        .aspect-w-16.aspect-h-9 {
            position: relative;
            padding-bottom: 56.25%;
        }

        .aspect-w-16.aspect-h-9 iframe {
            position: absolute;
            width: 100%;
            height: 100%;
            left: 0;
            top: 0;
            border: 0;
        }
    </style>

</x-app-layout>