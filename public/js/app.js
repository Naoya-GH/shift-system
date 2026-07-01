// 最小限の補助スクリプト（JS無効でもフォームは全て動作する）
document.addEventListener('DOMContentLoaded', function () {
    // シフト希望フォーム：選択中の○△×を視覚的にハイライト
    document.querySelectorAll('.status-option input[type="radio"]').forEach(function (input) {
        var sync = function () {
            input.closest('.status-option').classList.toggle('is-selected', input.checked);
        };
        input.addEventListener('change', function () {
            var group = document.getElementsByName(input.name);
            group.forEach(function (sibling) {
                sibling.closest('.status-option').classList.remove('is-selected');
            });
            sync();
        });
        sync();
    });

    // オーナー画面：全員出勤チェック用ボタンを動的に追加
    var table = document.querySelector('.owner-shift-form .staff-table');
    if (table) {
        var button = document.createElement('button');
        button.type = 'button';
        button.className = 'btn btn-secondary';
        button.textContent = '全員出勤';
        button.addEventListener('click', function () {
            table.querySelectorAll('input[name="assigned[]"]').forEach(function (checkbox) {
                checkbox.checked = true;
            });
        });
        table.parentNode.insertBefore(button, table);
    }
});
