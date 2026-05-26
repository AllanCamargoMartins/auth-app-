<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Posts') }} 
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="overflow-hidden">
                <div class="p-6">
                    <a href="{{ route('posts.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 mb-6 transition-colors">
                        😍 Adicione um novo Post
                    </a>
                </div>
            </div>
        </div>
    </div>

    @forelse($posts as $post)
        <div class="py-2">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-black overflow-hidden shadow-sm sm:rounded-lg border border-gray-800">
                    <div class="p-6 text-white">
                        @if($post->image)
                            <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="w-full max-h-[512px] object-cover rounded-lg mb-4">
                        @else
                            <div class="w-full h-96 bg-gray-900 rounded-lg mb-4 flex items-center justify-center border border-gray-800">
                                <span class="text-gray-400 text-lg">Sem imagem</span>
                            </div>
                        @endif

                        <div class="h-24 bg-gradient-to-r from-blue-500 to-purple-600 relative overflow-hidden flex items-end justify-between p-4 rounded-lg mb-4">
                            <div class="absolute inset-0 bg-black/20"></div>
                            
                            <h3 class="text-3xl font-bold text-white line-clamp-2 relative z-10">
                                {{ $post->title }}
                            </h3>

                            <div class="flex gap-2 relative z-10">
                                <a href="{{ route('posts.edit', $post) }}" class="px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg transition-colors">
                                    Editar
                                </a>
                                <form method="POST" action="{{ route('posts.destroy', $post) }}" class="inline-block m-0">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" onclick="return confirm('Tem certeza?')" class="px-4 py-2 bg-red-600 hover:bg-red-700 text-white font-semibold rounded-lg transition-colors">
                                        Deletar
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="mb-3">
                            <span class="inline-block px-3 py-1 text-xs font-semibold text-white bg-blue-600 rounded-full">
                                @foreach ($categorias as $categoria)
                                    @if($categoria->id == $post->categorias_id)
                                        Categoria # {{ $categoria->name }}
                                    @endif
                                @endforeach
                            </span>
                        </div>

                        <p class="pl-1 h-auto text-lg text-gray-300 line-clamp-3 mb-4">
                            {{ $post->text }}
                        </p>

                        <div class="flex justify-between items-center pt-4 border-t border-gray-800">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 py-4 text-center text-gray-500">
            Nenhum post encontrado
        </div>
    @endforelse
</x-app-layout>
