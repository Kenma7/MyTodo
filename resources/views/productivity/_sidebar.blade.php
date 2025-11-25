<div class="bg-white rounded-2xl p-5 shadow sticky top-28">

    {{-- TITLE --}}
    <h3 class="font-semibold text-lg text-[#5A4631]">Filters</h3>
    <p class="text-xs text-[#7B6A5A] mb-4">manage what you want to focus on</p>

    {{-- FILTER: STATUS --}}
    <div class="mb-6">
        <h4 class="text-sm font-medium text-[#5A4631] mb-2">Task Status</h4>

        <ul class="space-y-2">
            <li>
                <a href="{{ request()->fullUrlWithQuery(['filter' => 'all']) }}" class="flex items-center justify-between p-2 rounded-lg border text-[#5A4631]
                    {{ request('filter') === 'all' || request('filter') === null ? 'bg-[#FFECD1]' : 'bg-white' }}">
                    <span>All Tasks</span>
                </a>
            </li>

            <li>
                <a href="{{ request()->fullUrlWithQuery(['filter' => 'done']) }}" class="flex items-center justify-between p-2 rounded-lg border text-[#5A4631]
                    {{ request('filter') === 'done' ? 'bg-[#FFECD1]' : 'bg-white' }}">
                    <span>Completed</span>
                    <span class="text-green-500">✓</span>
                </a>
            </li>

            <li>
                <a href="{{ request()->fullUrlWithQuery(['filter' => 'undone']) }}" class="flex items-center justify-between p-2 rounded-lg border text-[#5A4631]
                    {{ request('filter') === 'undone' ? 'bg-[#FFECD1]' : 'bg-white' }}">
                    <span>Not Completed</span>
                    <span class="text-gray-400">☐</span>
                </a>
            </li>
        </ul>
    </div>

    {{-- FILTER: PLAYLIST --}}
    <div class="mb-6">
        <h4 class="text-sm font-medium text-[#5A4631] mb-2">Playlist Type</h4>

        <ul class="space-y-2">
            <li>
                <a href="{{ request()->fullUrlWithQuery(['ptype' => 'all']) }}" class="flex items-center justify-between p-2 rounded-lg border text-[#5A4631]
                    {{ request('ptype') === 'all' || request('ptype') === null ? 'bg-[#FFECD1]' : 'bg-white' }}">
                    <span>All Types</span>
                </a>
            </li>

            <li>
                <a href="{{ request()->fullUrlWithQuery(['ptype' => 'learning']) }}" class="flex items-center justify-between p-2 rounded-lg border text-[#5A4631]
                    {{ request('ptype') === 'learning' ? 'bg-[#FFECD1]' : 'bg-white' }}">
                    <span>Learning</span>
                </a>
            </li>

            <li>
                <a href="{{ request()->fullUrlWithQuery(['ptype' => 'music']) }}" class="flex items-center justify-between p-2 rounded-lg border text-[#5A4631]
                    {{ request('ptype') === 'music' ? 'bg-[#FFECD1]' : 'bg-white' }}">
                    <span>Music</span>
                </a>
            </li>
        </ul>
    </div>

    {{-- CLEAR FILTER --}}
    <div class="pt-3">
        <a href="{{ route('dashboard') }}"
            class="block text-center bg-[#5A4631] text-white py-2 rounded-xl shadow hover:opacity-90">
            Clear Filters
        </a>
    </div>

</div>