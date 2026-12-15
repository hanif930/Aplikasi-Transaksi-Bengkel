// AutoBengkel Pro Interactive Scripts
document.addEventListener("DOMContentLoaded", () => {
    // Auto-refresh Antrean Real-time jika halaman antrean aktif
    const queueLiveContainer = document.getElementById("realtime-queue-container");
    if (queueLiveContainer) {
        setInterval(() => {
            fetch(window.BASE_URL + "/booking/apiQueue")
                .then(res => res.json())
                .then(data => {
                    renderQueueCards(data);
                })
                .catch(err => console.log("Realtime queue poll error: ", err));
        }, 10000); // Polling setiap 10 detik
    }
});

function renderQueueCards(data) {
    const list = document.getElementById("queue-items-list");
    if (!list) return;

    if (data.length === 0) {
        list.innerHTML = `<div class="col-12 text-center py-5 text-muted"><i class="fas fa-calendar-check fa-3x mb-3"></i><p>Belum ada antrean servis saat ini.</p></div>`;
        return;
    }

    let html = "";
    data.forEach(item => {
        let badgeClass = "bg-warning text-dark";
        let statusText = "Menunggu Check-in";
        if (item.status === 'checked_in') { badgeClass = "bg-info text-dark"; statusText = "Antre Siap Servis"; }
        if (item.status === 'in_progress') { badgeClass = "bg-primary"; statusText = "Sedang Dikerjakan"; }
        if (item.status === 'testing') { badgeClass = "bg-purple text-white"; statusText = "Pengecekan Akhir"; }
        if (item.status === 'completed') { badgeClass = "bg-success"; statusText = "Selesai Siap Diambil"; }

        html += `
            <div class="col-md-6 col-lg-4 mb-3">
                <div class="card h-100 queue-box ${item.status}">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge ${badgeClass}">${statusText}</span>
                            <span class="fs-4 fw-bold text-primary">#${item.queue_number || '-'}</span>
                        </div>
                        <h5 class="card-title fw-bold text-dark mb-1">${escapeHtml(item.license_plate)}</h5>
                        <p class="text-muted small mb-2"><i class="fas fa-car me-1"></i> ${escapeHtml(item.vehicle_brand_model)}</p>
                        <div class="border-top pt-2 small">
                            <div><strong>Layanan:</strong> ${escapeHtml(item.service_type)}</div>
                            <div><strong>Customer:</strong> ${escapeHtml(maskName(item.customer_name))}</div>
                            ${item.mechanic_name ? `<div class="text-primary mt-1"><i class="fas fa-user-cog me-1"></i> <strong>Mekanik:</strong> ${escapeHtml(item.mechanic_name)}</div>` : ''}
                        </div>
                    </div>
                </div>
            </div>
        `;
    });
    list.innerHTML = html;
}

function escapeHtml(text) {
    if (!text) return "";
    return text.replace(/[&<>"']/g, function(m) {
        return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#039;' }[m];
    });
}

function maskName(name) {
    if (!name) return "";
    const parts = name.split(" ");
    if (parts.length > 1) {
        return parts[0] + " " + parts[1].charAt(0) + "***";
    }
    return name.substring(0, 3) + "***";
}
