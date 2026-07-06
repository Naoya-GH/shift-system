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
            var details = input.closest('details.day-editor');
            if (details) {
                updateDaySummary(details);
            }
        });
        sync();
    });

    // シフト希望フォーム：出勤・退勤時間だけを変更した場合もサマリーに反映する
    document.querySelectorAll('.time-range select').forEach(function (select) {
        select.addEventListener('change', function () {
            var details = select.closest('details.day-editor');
            if (details) {
                updateDaySummary(details);
            }
        });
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

    // シフト希望フォーム：送信時はAPI経由で保存し、失敗時のみ通常のフォーム送信にフォールバックする
    var requestForm = document.querySelector('.request-form');
    if (requestForm) {
        requestForm.addEventListener('submit', function (e) {
            e.preventDefault();

            var csrfMeta = document.querySelector('meta[name="csrf-token"]');

            fetch('/api/shift-requests', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-Token': csrfMeta ? csrfMeta.content : ''
                },
                credentials: 'same-origin',
                body: JSON.stringify({
                    month: requestForm.dataset.month,
                    entries: buildEntriesPayload(requestForm)
                })
            })
                .then(function (res) {
                    return res.json().then(function (data) {
                        return { ok: res.ok, data: data };
                    });
                })
                .then(function (result) {
                    if (result.ok && result.data.ok) {
                        requestForm.querySelectorAll('details.day-editor[open]').forEach(function (details) {
                            details.open = false;
                        });
                        showFlash('シフト希望を保存しました。');
                    } else {
                        showFlash(result.data.error || '保存に失敗しました。');
                    }
                })
                .catch(function () {
                    requestForm.submit();
                });
        });
    }
});

// 折りたたみ表示（summary）の○△バッジを、現在選択中の内容に合わせて更新する
function updateDaySummary(details) {
    var summary = details.querySelector('.day-summary');
    if (!summary) {
        return;
    }

    var badges = [];
    details.querySelectorAll('.slot-editor').forEach(function (slotEditor) {
        var checked = slotEditor.querySelector('.status-options input[type="radio"]:checked');
        if (!checked) {
            return;
        }
        var label = checked.closest('.status-option').textContent.trim();
        var html = '<span class="status-badge status-badge-' + checked.value + '">' + label + '</span>';

        var selects = slotEditor.querySelectorAll('.time-range select');
        var startTime = selects[0] ? selects[0].value : '';
        var endTime = selects[1] ? selects[1].value : '';
        if (startTime !== '' || endTime !== '') {
            html += '<span class="time-text">' + startTime + '〜' + endTime + '</span>';
        }

        badges.push(html);
    });

    summary.innerHTML = badges.join('');
}

// フォームの entries[日付][区分][status|memo] を入れ子オブジェクトに変換する
function buildEntriesPayload(form) {
    var entries = {};
    new FormData(form).forEach(function (value, key) {
        var match = key.match(/^entries\[([^\]]+)]\[([^\]]*)]\[(status|memo|startTime|endTime)]$/);
        if (!match) {
            return;
        }
        var date = match[1], slot = match[2], field = match[3];
        if (slot === '_') {
            slot = ''; // '_' はサーバー側で区分なしを表すプレースホルダー（entries[日付][][status]がPHPで自動連番になるのを避けるため）
        }
        entries[date] = entries[date] || {};
        entries[date][slot] = entries[date][slot] || {};
        entries[date][slot][field] = value;
    });
    return entries;
}

// スタッフ管理画面：氏名変更・削除確認は window.prompt/confirm を使わず自作モーダルで行う
// （埋め込みブラウザ等、環境によっては window.prompt/confirm が使えないため）
var renameModalForm = null;

function openRenameModal(form, currentName, currentDisplayName) {
    renameModalForm = form;
    document.getElementById('rename-modal-name-input').value = currentName;
    document.getElementById('rename-modal-display-input').value = currentDisplayName;
    document.getElementById('rename-modal').hidden = false;
    document.getElementById('rename-modal-name-input').focus();
}

function closeRenameModal() {
    document.getElementById('rename-modal').hidden = true;
    renameModalForm = null;
}

function confirmRenameModal() {
    var newName = document.getElementById('rename-modal-name-input').value.trim();
    var newDisplayName = document.getElementById('rename-modal-display-input').value.trim();
    if (newName === '' || !renameModalForm) {
        return;
    }
    renameModalForm.querySelector('input[name="name"]').value = newName;
    renameModalForm.querySelector('input[name="display_name"]').value = newDisplayName;
    renameModalForm.submit();
}

var confirmModalForm = null;

function openConfirmModal(form, message) {
    confirmModalForm = form;
    document.getElementById('confirm-modal-message').textContent = message;
    document.getElementById('confirm-modal').hidden = false;
}

function closeConfirmModal() {
    document.getElementById('confirm-modal').hidden = true;
    confirmModalForm = null;
}

function confirmConfirmModal() {
    if (confirmModalForm) {
        confirmModalForm.submit();
    }
}

function showFlash(message) {
    var main = document.querySelector('.app-main');
    var existing = main.querySelector('.flash-message');
    if (existing) {
        existing.remove();
    }
    var p = document.createElement('p');
    p.className = 'flash-message';
    p.textContent = message;
    main.insertBefore(p, main.firstChild);
    window.scrollTo({ top: 0, behavior: 'smooth' });
}
