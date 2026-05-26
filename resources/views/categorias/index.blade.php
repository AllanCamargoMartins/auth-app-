<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Categorias') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <div class="overflow-hidden shadow-sm sm:rounded-lg" style="background-color: #ffffff; border: 1px solid #e5e7eb; padding: 24px;">
                
                <div style="margin-bottom: 24px; display: block;">
                    <a href="{{ route('categorias.create') }}"
                       style="display: inline-flex; align-items: center; padding: 10px 20px; background-color: #1d4ed8; color: #ffffff; font-weight: bold; font-size: 14px; text-transform: uppercase; letter-spacing: 0.1em; text-decoration: none; border-radius: 6px; box-shadow: 0 1px 3px rgba(0,0,0,0.15); transition: background-color 0.2s;">
                        <span style="margin-right: 8px;">➕</span> Adicione uma nova categoria
                    </a>
                </div>

                <div style="overflow-x: auto; width: 100%;">
                    <table style="width: 100%; border-collapse: collapse; background-color: #ffffff; border: 1px solid #d1d5db; color: #000000;">
                        <thead>
                            <tr style="background-color: #f3f4f6; border-bottom: 2px solid #cbd5e1;">
                                <th style="padding: 12px 24px; text-align: left; font-weight: bold; color: #0f172a; border-right: 1px solid #d1d5db; font-size: 14px;">Name</th>
                                <th style="padding: 12px 24px; text-align: left; font-weight: bold; color: #0f172a; border-right: 1px solid #d1d5db; font-size: 14px;">Editar</th>
                                <th style="padding: 12px 24px; text-align: left; font-weight: bold; color: #0f172a; font-size: 14px;">Deletar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($categorias as $categoria)
                                <tr style="border-bottom: 1px solid #e5e7eb; color: #000000;">
                                    
                                    <td style="padding: 16px 24px; font-size: 14px; font-weight: 500; color: #000000; border-right: 1px solid #d1d5db;">
                                        {{ $categoria->name ?? 'Sem nome definido' }}
                                    </td>
                                    
                                    <td style="padding: 16px 24px; font-size: 14px; border-right: 1px solid #d1d5db;">
                                        <a href="{{ route('categorias.edit', $categoria) }}" 
                                           style="color: #2563eb !important; font-weight: bold; text-decoration: underline; display: block; line-height: 1rem;">
                                            Editar
                                        </a>
                                    </td>
                                    
                                    <td style="padding: 16px 24px; font-size: 14px;">
                                        <form method="POST" action="{{ route('categorias.destroy', $categoria) }}" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('Tem certeza?')" 
                                                    style="color: #dc2626; font-weight: bold; text-decoration: underline; background: none; border: none; padding: 0; cursor: pointer; font-size: 14px; display: block; line-height: 1rem;">
                                                Deletar
                                            </button>
                                        </form>
                                    </td>

                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>