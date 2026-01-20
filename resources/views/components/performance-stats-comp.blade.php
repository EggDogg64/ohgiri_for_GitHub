<div class="flex justify-center m-4">
    <table class="w-[300px] border border-black bg-blue-100">
        <tbody>
           
            <tr class="border border-black ">
                <th class="border-r border-black  px-3 py-2 text-left">X(Twitter)</th>
                <td class="px-3 py-2 text-center">
                    @if($twitterID !== null)
                      <a href="https://x.com/{{ltrim($twitterID, '@')  }}"
                         class="ml-2 text-blue-600 hover:text-blue-800 hover:underline transition  px-2s"
                         target="_blank" rel="noopener">
                         {{ $twitterID }}
                      </a>
                    @endif
                    
                </td>
            </tr>
            <tr class="border border-black ">
                <th class="border-r border-black  px-3 py-2 text-left">1位になった回数</th>
                <td class="px-3 py-2 text-center">{{ $stats->first_place }}</td>
            </tr>
            <tr class="border border-black ">
                <th class="border-r border-black  px-3 py-2 text-left">2位になった回数</th>
                <td class="px-3 py-2 text-center">{{ $stats->second_place }}</td>
            </tr>
            <tr class="border border-black ">
                <th class="border-r border-black  px-3 py-2 text-left">3位になった回数</th>
                <td class="px-3 py-2 text-center">{{ $stats->third_place }}</td>
            </tr>
            <tr>
                <th class="border-r border-black px-3 py-2 text-left">入賞した回数</th>
                <td class="px-3 py-2 text-center">{{ $stats->top8_count }}</td>
            </tr>
        </tbody>
    </table>
</div>