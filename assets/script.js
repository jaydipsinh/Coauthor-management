// Track lock state to detect lost lock
let lockState = 'ok';

function startLockRefresh(articleId, userId) {
  fetch('api/lock_refresh.php', {
    method: 'POST',
    headers: {'Content-Type': 'application/x-www-form-urlencoded'},
    body: `id=${articleId}&user_id=${userId}`
  }).then(res => res.json()).then(data => {
    if (data.status === 'locked') {
      if (lockState === 'ok') {
        alert(data.message || 'This article is locked by another user or you lost the lock.');
        document.querySelector('#editForm').style.display = 'none';
      }
      lockState = 'locked';
    } else {
      lockState = 'ok';
      setTimeout(() => startLockRefresh(articleId, userId), 30000); // every 30 sec
    }
  }).catch(() => {
    alert('Lost connection to server. Editing is disabled.');
    document.querySelector('#editForm').style.display = 'none';
    lockState = 'locked';
  });
}

// Release lock on page unload
function releaseLock(articleId, userId) {
  if (!articleId || !userId) return;
  navigator.sendBeacon && navigator.sendBeacon(
    'api/release_lock.php',
    new URLSearchParams({article_id: articleId, user_id: userId})
  );
}

window.addEventListener('beforeunload', function() {
  const articleId = document.querySelector('input[name="id"]')?.value;
  if (typeof userId !== 'undefined') {
    releaseLock(articleId, userId);
  }
});

document.getElementById('editForm')?.addEventListener('submit', function(e) {
  e.preventDefault();
  const formData = new FormData(this);
  fetch('api/edit_article.php', { method: 'POST', body: formData })
    .then(r => r.text())
    .then(t => {
      document.getElementById('msg').innerText = 'Saved successfully!';
      // Release lock after save
      const articleId = formData.get('id');
      if (typeof userId !== 'undefined') {
        releaseLock(articleId, userId);
      }
    });
});
