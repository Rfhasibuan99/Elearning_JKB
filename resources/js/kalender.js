document.addEventListener("DOMContentLoaded", function() {
    let date = new Date();
    const monthSelect = document.getElementById("monthSelect");
    const yearSelect = document.getElementById("yearSelect");
    const calendarBody = document.getElementById("calendarBody");

    const months = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", 
                    "Juli", "Agustus", "September", "Oktober", "November", "Desember"];

    // 1. Inisialisasi Dropdown
    function initDropdowns() {
        // Isi Bulan
        months.forEach((m, index) => {
            let opt = document.createElement("option");
            opt.value = index;
            opt.text = m;
            monthSelect.add(opt);
        });

        // Isi Tahun (dari 10 tahun lalu sampai 10 tahun depan)
        let currentYear = new Date().getFullYear();
        for (let i = currentYear - 10; i <= currentYear + 10; i++) {
            let opt = document.createElement("option");
            opt.value = i;
            opt.text = i;
            yearSelect.add(opt);
        }
    }

    function renderCalendar() {
        if (!monthSelect || !calendarBody) return;

        const year = date.getFullYear();
        const month = date.getMonth();

        // Update nilai dropdown agar sinkron dengan tombol prev/next
        monthSelect.value = month;
        yearSelect.value = year;

        const firstDay = new Date(year, month, 1).getDay();
        const lastDate = new Date(year, month + 1, 0).getDate();
        const today = new Date();

        calendarBody.innerHTML = "";
        let html = "<tr>";

        for (let i = 0; i < firstDay; i++) {
            html += "<td></td>";
        }

        for (let i = 1; i <= lastDate; i++) {
            if ((firstDay + i - 1) % 7 === 0 && i !== 1) {
                html += "</tr><tr>";
            }

            const isToday = i === today.getDate() && 
                            month === today.getMonth() && 
                            year === today.getFullYear();

            const activeClass = isToday ? 'bg-dark text-white rounded-circle' : '';
            html += `<td class="${activeClass}">${i}</td>`;
        }

        html += "</tr>";
        calendarBody.innerHTML = html;
    }

    // Event Listener saat dropdown diubah
    monthSelect.addEventListener("change", () => {
        date.setMonth(monthSelect.value);
        renderCalendar();
    });

    yearSelect.addEventListener("change", () => {
        date.setFullYear(yearSelect.value);
        renderCalendar();
    });

    window.changeMonth = function(dir) {
        date.setMonth(date.getMonth() + dir);
        renderCalendar();
    }

    initDropdowns();
    renderCalendar();
});