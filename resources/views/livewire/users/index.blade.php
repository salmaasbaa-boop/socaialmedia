<div class="p-6 lg:p-10">
    <div class="max-w-7xl mx-auto">

        <div class="mb-10">
            <h2 class="text-3xl font-black text-gray-800 tracking-tighter uppercase italic">
                Community <span class="text-transparent bg-clip-text bg-gradient-to-r from-[#FF0050] to-[#8338ec]">Directory</span>
            </h2>
            <p class="text-gray-400 text-sm font-medium mt-1">Manage users, roles, and account permissions</p>
        </div>

        <div class="bg-white rounded-[2.5rem] shadow-[0_20px_60px_rgba(0,0,0,0.03)] border border-gray-100 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-50">
                    <thead class="bg-gray-50/50">
                        <tr>
                            <th class="px-8 py-5 text-left text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Member</th>
                            <th class="px-6 py-5 text-left text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Handle</th>
                            <th class="px-6 py-5 text-left text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Activity</th>
                            <th class="px-6 py-5 text-left text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Status</th>
                            <th class="px-6 py-5 text-left text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Role</th>
                            <th class="px-6 py-5 text-right text-[10px] font-black text-gray-400 uppercase tracking-[0.2em]">Management</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-50">
                        @foreach($users as $user)
                        <tr class="hover:bg-gray-50/80 transition-all duration-200 group">
                            <td class="px-8 py-5 whitespace-nowrap">
                                <a href="{{ route('profile', ['username' => $user->username]) }}" class="flex items-center">
                                    <div class="relative">
                                        <img class="h-12 w-12 rounded-[1rem] object-cover ring-2 ring-white shadow-sm group-hover:scale-105 transition-transform" src="{{ $user->profile_photo_url }}" alt="{{ $user->name }}">
                                        <div class="absolute -bottom-1 -right-1 h-3.5 w-3.5 bg-green-500 border-2 border-white rounded-full"></div>
                                    </div>
                                    <div class="ml-4">
                                        <div class="text-sm font-bold text-gray-800 tracking-tight">{{ $user->name }}</div>
                                        <div class="text-[11px] text-gray-400 font-medium">{{ $user->email }}</div>
                                    </div>
                                </a>
                            </td>

                            <td class="px-6 py-5 whitespace-nowrap">
                                <div class="text-sm font-extrabold text-[#8338ec]">@<span>{{ $user->username }}</span></div>
                                <div class="inline-flex items-center mt-1">
                                    @if($user->is_private)
                                        <span class="text-[9px] font-bold text-amber-500 bg-amber-50 px-2 py-0.5 rounded-md uppercase tracking-tighter">🔒 Private</span>
                                    @else
                                        <span class="text-[9px] font-bold text-blue-500 bg-blue-50 px-2 py-0.5 rounded-md uppercase tracking-tighter">🌍 Public</span>
                                    @endif
                                </div>
                            </td>

                            <td class="px-6 py-5 whitespace-nowrap">
                                <div class="flex items-center space-x-4">
                                    <div class="flex flex-col">
                                        <span class="text-xs font-black text-gray-700">{{ $user->followers_count }}</span>
                                        <span class="text-[9px] text-gray-400 uppercase font-bold tracking-tighter">Fans</span>
                                    </div>
                                    <div class="h-6 w-px bg-gray-100"></div>
                                    <div class="flex flex-col">
                                        <span class="text-xs font-black text-gray-700">{{ $user->posts_count }}</span>
                                        <span class="text-[9px] text-gray-400 uppercase font-bold tracking-tighter">Posts</span>
                                    </div>
                                </div>
                            </td>

                            <td class="px-6 py-5 whitespace-nowrap">
                                <span class="px-3 py-1 text-[10px] font-black uppercase rounded-full bg-green-50 text-green-600 border border-green-100 tracking-widest">
                                    Active
                                </span>
                            </td>

                            <td class="px-6 py-5 whitespace-nowrap">
                                @if($user->role_id === 2)
                                    <span class="text-[10px] font-black px-2.5 py-1 bg-gray-900 text-white rounded-lg shadow-sm italic uppercase tracking-widest">Admin</span>
                                @else
                                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">Member</span>
                                @endif
                            </td>

                            <td class="px-8 py-5 whitespace-nowrap text-right text-xs font-bold">
                                <div class="flex justify-end items-center space-x-4">
                                    <a href="{{ route('users.edit', ['user' => $user->id ]) }}" class="text-gray-400 hover:text-[#8338ec] transition-colors uppercase tracking-widest">
                                        Edit
                                    </a>
                                    <button class="text-gray-300 hover:text-[#FF0050] transition-colors uppercase tracking-widest">
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-10 flex justify-center">
            <div class="bg-white px-6 py-3 rounded-2xl shadow-sm border border-gray-100 min-w-[200px] text-center">
                @if(method_exists($users, 'links'))
                    {{ $users->links() }}
                @else
                    <span class="text-[10px] font-black text-gray-400 uppercase tracking-widest">
                        Total Members: {{ $users->count() }}
                    </span>
                @endif
            </div>
        </div>

    </div>
</div>
