<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>大喜利パーク</title>
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@splidejs/splide/dist/css/splide.min.css">
        <script src="https://cdn.jsdelivr.net/npm/@splidejs/splide/dist/js/splide.min.js"></script>
        @vite(['resources/css/app.css','resources/js/app.js',])
    </head>
    <style>
    table, th, td {
        border: 1px solid #000; /* 枠線 */
        border-collapse: collapse; /* 二重線を防ぐ */
        padding: 6px; /* 見やすくする */
    }
    </style>
    <body class="flex flex-col min-h-screen bg-gray-100 text-gray-900 font-sans">
    
    <x-nav-component/>
    
    <main class="flex flex-grow items-center justify-center">
        
        <div class="max-w-4xl mx-auto p-4  space-y-2">
            <!-- Chat feature bubbles -->
             <h4 class="text-xl font-bold text-center">Odai </h4>
             <div class="max-w-4xl mx-auto p-4">  <!-- ★ フォーム全体の幅調整 -->
    <form action="odaiEdit" method="POST" enctype="multipart/form-data">
        @csrf
        <p class="border border-1 bg-blue-300 p-2">Unused Odai- ID {{ $odai->id }}</p>

{{-- Content Type Toggle --}}
<div class="mb-4">
    <label class="block text-gray-700 mb-1">Content Type</label>
    <input type="hidden" name="odaiId" value="{{ $odai->id }}">

    <div class="flex space-x-4">
        <label class="flex items-center space-x-2 cursor-pointer">
            <input type="radio" name="type" value="text" id="type-text"
                   class="form-radio" @if($odai->type === 'text') checked @endif>
            <span>Text</span>
        </label>

        <label class="flex items-center space-x-2 cursor-pointer">
            <input type="radio" name="type" value="image" id="type-image"
                   class="form-radio" @if($odai->type === 'image') checked @endif>
            <span>Image</span>
        </label>
    </div>
</div>


{{-- Text Input --}}
<div id="text-input-block" class="mb-4">
    <label for="content" class="block text-gray-700">Content</label>
    <input type="text"
           name="content"
           id="content"
           class="w-[800px] border-gray-300 rounded mt-1"
           value="{{ $odai->content }}"
           >
</div>


{{-- Image Input + Preview --}}
<div id="image-input-block"
     class="mb-4 @if($odai->type === 'image') @else hidden @endif">
    <label class="block text-gray-700">Content Image</label>

    <input type="file"
           name="media"
           accept="image/*"
           id="content-image-input"
           class="mt-1"
           >

    {{-- Preview Wrapper --}}
 <div id="preview-wrapper"
     class="w-48 mt-2 @if($odai->type === 'image' && $odai->media_path) @else hidden @endif">

    <img id="content-image-preview"
         class="w-48 h-auto rounded border"
         alt="Image Preview"
         src="{{ $odai->media_path ?  asset('storage/' . $odai->media_path) : '' }}">

    <button type="button"
            id="cancel-preview-btn"
            class="mt-2 bg-blue-500 text-white text-xs px-3 py-1 rounded w-full">
        Remove Preview
    </button>

</div>
</div>
        <div class="mb-4">
            <label for="voting_deadline" class="block text-gray-700">Answer Start</label>
            <input type="datetime-local"
                   name="answer_start"
                   class="w-[800px] border-gray-300 rounded mt-1"
                   value="{{ $odai->answer_start }}"
                   >
        </div>

        <div class="mb-4">
            <label for="voting_deadline" class="block text-gray-700">Answer Deadline</label>
            <input type="datetime-local"
                   name="answer_deadline"
                   class="w-[800px] border-gray-300 rounded mt-1"
                   value="{{ $odai->answer_deadline }}"
                   >
        </div>

        <div class="mb-4">
            <label for="voting_deadline" class="block text-gray-700">Voting Deadline</label>
            <input type="datetime-local"
                   name="voting_deadline"
                   class="w-[800px] border-gray-300 rounded mt-1"
                   value="{{ $odai->voting_deadline }}"
                   >
        </div>

        <div class="flex justify-end space-x-2">
            <a href="/odaiList"
                   class="bg-gray-400 text-white px-4 py-2 rounded inline-block">
                Cancel
            </a>

            <button type="submit" class="bg-blue-500 text-white px-4 py-2 rounded">
                Submit
            </button>
        </div>

    </form>
</div>

<script>
    const typeText = document.getElementById('type-text');
    const typeImage = document.getElementById('type-image');

    const textBlock = document.getElementById('text-input-block');
    const imageBlock = document.getElementById('image-input-block');

    const imageInput = document.getElementById('content-image-input');
    const imagePreview = document.getElementById('content-image-preview');
    const previewWrapper = document.getElementById('preview-wrapper');
    const cancelBtn = document.getElementById('cancel-preview-btn');

    const contentInput = document.getElementById('content');
    const mediaInput = document.getElementById('content-image-input');
    // Content Type の切り替え
function toggleContentType() {
    if (typeText.checked) {
        textBlock.classList.remove('hidden');
        contentInput.required = true;

        imageBlock.classList.add('hidden');
        mediaInput.required = false;
        resetImagePreview();

    } else {
        textBlock.classList.add('hidden');
        contentInput.required = false;

        imageBlock.classList.remove('hidden');
        mediaInput.required = true;
    }
}

    // 初期状態でトグル調整
    toggleContentType();

    typeText.addEventListener('change', toggleContentType);
    typeImage.addEventListener('change', toggleContentType);

    // ファイル選択でプレビュー更新
    imageInput.addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (file) {
            imagePreview.src = URL.createObjectURL(file);
            previewWrapper.classList.remove('hidden');
        }
    });

    // プレビュー削除処理
    function resetImagePreview() {
        imageInput.value = "";
        imagePreview.src = "";
        previewWrapper.classList.add('hidden');
    }

    cancelBtn.addEventListener('click', resetImagePreview);
</script>

               
            

        </div>

    </main>
    <footer class="bg-gray-900 text-white text-center p-4">
        <p>© {!! date('Y') !!} AISuperChat Service. All rights reserved.</p>
    </footer>
    </body>
</html>