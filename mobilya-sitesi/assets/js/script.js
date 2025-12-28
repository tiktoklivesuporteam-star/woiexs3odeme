function sepeteEkle(id) {
    fetch('sepete-ekle.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'urun_id=' + id
    }).then(response => response.text()).then(() => {
        // update UI: reload page to refresh cart and stock
        location.reload();
    }).catch(err => alert('Hata: ' + err));
}

function sepetGuncelle(urun_id, action) {
    fetch('sepet-guncelle.php', {
        method: 'POST',
        headers: {'Content-Type': 'application/x-www-form-urlencoded'},
        body: 'urun_id=' + encodeURIComponent(urun_id) + '&action=' + encodeURIComponent(action)
    }).then(r => r.text()).then(() => {
        location.reload();
    }).catch(e => alert('Hata: ' + e));
}
