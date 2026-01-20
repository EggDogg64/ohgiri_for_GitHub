

document.getElementById('remove').addEventListener('click', function(e) {
        if (!confirm('投稿を取り消しますか？')) {
            e.preventDefault(); // フォーム送信をキャンセル
        }
    });



