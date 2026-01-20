<x-app-layout>    
<style>
    table, th, td {
        border: 1px solid #000; /* 枠線 */
        border-collapse: collapse; /* 二重線を防ぐ */
        padding: 6px; /* 見やすくする */
    }
    </style>

    @if (session('success'))
    <div class="bg-green-200 text-green-800 p-3 rounded text-center">
        {{ session('success') }}
    </div>
    @endif

    @if (session('error'))
    <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-4 text-center">
        {{ session('error') }}
    </div>
    @endif

        <div class="max-w-4xl mx-auto p-4  space-y-2">
            <!-- Chat feature bubbles -->
             <h4 class="text-xl font-bold text-center">Odai List</h4>
             <div class="flex justify-center">
                    <a href="/admin/createOdai"  
                    class="my-3 px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                 お題を作る</a>

                </div>
            <th scope="col">
                @php
                   $nextOrder = $order === 'asc' ? 'desc' : 'asc';
                @endphp

                 <a href="{{ route('admin.odaiList', ['order' => $nextOrder]) }}"
                   class="text-blue-600 hover:underline">
                         ID昇順/降順-切り替え
                          {{ $order === 'asc' ? '▲' : '▼' }}
                     </a>
            </th>

             <div >
                

                <table>
                <tr class="border border-1 border-black">
                    <th scope="col">ID</th>
                    <th scope="col">State</th>
                    <th scope="col">Odai</th>
                    <th scope="col">Answer Start</th>
                    <th scope="col">Answer DeadLine</th>
                    <th scope="col">Voting DeadLine</th>
                </tr>
                @foreach ($odais as $i => $a_odai)
                <tr class="border border-1 border-black">
                   
                    <td>
                    @if($a_odai->state === 'Unused')
                            <a href="{{ route('admin.odaiEdit', ['odaiId' => $a_odai->id]) }}"
                               class="text-blue-600 hover:underline">
                                  {{ $a_odai->id }}
                            </a>
                    @else 
                        {{ $a_odai->id }}
                    @endif
                    </td>
                   
                    <td>{{ $a_odai->state }}</td>
                    @if($a_odai->content !== null)
                    <td>{{ $a_odai->content }}</td>
                    @else
                    <td> <img src= "{{  asset('storage/' .   $a_odai->media_path) }}" alt="sample" class=" img-40  mb-6"> </td>
                    @endif
                    <td>{{ $a_odai->answer_start }}</td>
                    <td>{{ $a_odai->answer_deadline }}</td>
                    <td>{{ $a_odai->voting_deadline }}</td>
                </tr>
                @endforeach
                </table>
             </div>

                <div class="mt-4">
                    {{ $odais->links() }}
                </div>

                
      
            

        </div>
            <style>
          
            .img-40 {
                width: 40%;
                height: auto;      /* ★縦横比を維持 */
            }
        </style>
    
</x-app-layout>  
   