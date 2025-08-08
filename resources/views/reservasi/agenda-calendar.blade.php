<!-- Kalender Agenda Diskominfo (FullCalendar) -->
@push('styles')
<style>
body, .min-h-screen, html {
    background: #F7F9FB !important;
}
body {
    min-height: 100vh;
}
/* Lebar card utama kalender disamakan dengan card bawah kalender (1280px) */
/* Lebar card utama kalender disamakan dengan card bawah kalender (1280px) dan ujung sedikit bulat */
.kalender-card-utama {
    width: 100%;
    max-width: 1150px;
    margin: 90px auto 16px auto;
    background: #fff;
    border-top-left-radius: 14px;
    border-top-right-radius: 14px;
    border-bottom-left-radius: 0;
    border-bottom-right-radius: 0;
    box-shadow: 0 8px 32px 0 rgba(30,42,90,0.13), 0 2px 8px rgba(37,99,235,0.13);
    overflow: visible;
    padding: 24px 24px 16px 24px;
    transition: box-shadow 0.2s, padding 0.2s, border-radius 0.2s;
}
@media (max-width: 900px) {
  .kalender-card-utama {
    padding: 16px 8px 8px 8px;
    margin: 56px 0 8px 0;
    border-top-left-radius: 16px;
    border-top-right-radius: 16px;
    border-bottom-left-radius: 0;
    border-bottom-right-radius: 0;
    box-shadow: 0 8px 32px 0 rgba(30,42,90,0.13), 0 2px 8px rgba(37,99,235,0.13);
  }
}
@media (max-width: 640px) {
  .kalender-card-utama {
    padding: 8px 8px 4px 8px;
    margin: 32px 0 2px 0;
    border-top-left-radius: 8px;
    border-top-right-radius: 8px;
    border-bottom-left-radius: 0;
    border-bottom-right-radius: 0;
    min-width: 0;
    box-shadow: 0 8px 32px 0 rgba(30,42,90,0.13), 0 2px 8px rgba(37,99,235,0.13);
  }
  .kalender-card-calendar {
    padding-left: 8px;
    padding-right: 8px;
  }
  .calendar-header-responsive {
    padding-left: 8px !important;
    padding-right: 8px !important;
  }
}

/* Responsive: make calendar container scrollable horizontally if too small */
.kalender-card-calendar, #calendar {
  min-width: 0;
}
@media (max-width: 640px) {
  .kalender-card-calendar {
    overflow-x: auto;
    width: 100vw;
    min-width: 0;
    padding: 0 0.5rem;
    box-sizing: border-box;
  }
  #calendar {
    min-width: 320px;
    width: 100%;
    max-width: 100vw;
    overflow-x: auto;
  }
}

/* Responsive: shrink font and padding for calendar header */
@media (max-width: 640px) {
  .calendar-header-responsive {
    padding-left: 0.25rem !important;
    padding-right: 0.25rem !important;
    min-width: 0;
  }
  .calendar-nav-title span {
    font-size: 0.85rem !important;
  }
}

/* Responsive: prevent content from overlapping and keep clear spacing */
@media (max-width: 480px) {
  .calendar-header-responsive {
    flex-direction: column;
    gap: 8px 0;
  }
  .calendar-nav-title {
    width: 100%;
    justify-content: center;
    flex-wrap: wrap;
    gap: 4px 0;
  }
}
/* Responsive header: stack on small screens */
.calendar-header-responsive {
    display: flex;
    flex-direction: row;
    align-items: center;
    justify-content: center;
    gap: 0;
}
@media (max-width: 640px) {
  .calendar-header-responsive {
    flex-direction: column;
    align-items: stretch;
    gap: 8px 0;
    padding-left: 0 !important;
    padding-right: 0 !important;
  }
  .calendar-nav-title {
    justify-content: center;
    margin-bottom: 4px;
  }
}
.calendar-nav-title {
    display: flex;
    align-items: center;
    gap: 0.25rem;
}
.bg-white.border {
    min-width: 36px;
    min-height: 36px;
    font-size: 0.95rem;
}
@media (max-width: 640px) {
  .bg-white.border {
    min-width: 32px;
    min-height: 32px;
    font-size: 0.85rem;
  }
}
.bg-white.border:hover {
    background: #F3F4F6 !important;
    color: #22223B !important;
    transition: background 0.15s, color 0.15s;
}
/* Card bawah kalender, ujung bawah sedikit bulat */
.kalender-card-calendar {
    background: #fff;
    border-radius: 0 0 14px 14px;
    box-shadow: 0 8px 32px 0 rgba(30,42,90,0.13), 0 2px 8px rgba(37,99,235,0.13);
    padding: 0 0 24px 0;
    margin-top: 0;
    overflow: visible;
    width: 100%;
    max-width: 1150px;
    min-width: 0;
    transition: box-shadow 0.2s, border-radius 0.2s;
    border-left: 1.5px solid #e5e7eb;
    border-right: 1.5px solid #e5e7eb;
    border-bottom: 1.5px solid #e5e7eb;
}
@media (max-width: 900px) {
  .kalender-card-calendar {
    border-radius: 0 0 16px 16px;
    max-width: 100%;
  }
}
@media (max-width: 640px) {
  .kalender-card-calendar {
    border-radius: 0 0 10px 10px;
    max-width: 100%;
  }
}
.kalender-card-calendar #calendar {
    border-radius: 0 !important;
    overflow: hidden;
    width: 100%;
    height: 100%;
}
.fc {
    border-radius: 18px;
    overflow: hidden;
    background: #fff;
    width: 100%;
    height: 100%;
    transition: border-radius 0.2s;
}
@media (max-width: 900px) {
  .fc {
    border-radius: 12px;
  }
}
@media (max-width: 640px) {
  .fc {
    border-radius: 6px;
  }
}
.fc .fc-scrollgrid {
    border-radius: 18px;
    overflow: hidden;
    width: 100%;
    height: 100%;
    border: none !important;
    transition: border-radius 0.2s;
}
@media (max-width: 900px) {
  .fc .fc-scrollgrid {
    border-radius: 12px;
  }
}
@media (max-width: 640px) {
  .fc .fc-scrollgrid {
    border-radius: 6px;
  }
}
.fc .fc-scrollgrid-section.fc-scrollgrid-section-header > th:first-child,
.fc .fc-scrollgrid-section.fc-scrollgrid-section-header > th:last-child,
.fc .fc-scrollgrid-section.fc-scrollgrid-section-body > td:first-child,
.fc .fc-scrollgrid-section.fc-scrollgrid-section-body > td:last-child {
    border-left: none !important;
    border-right: none !important;
}
.fc .fc-scrollgrid-section.fc-scrollgrid-section-header > th {
    border-top: none !important;
}
.fc .fc-scrollgrid-section.fc-scrollgrid-section-body > td {
    border-bottom: none !important;
}
.fc .fc-daygrid-day {
    border-radius: 0 !important;
    border-width: 1px !important;
    border-style: solid !important;
    border-color: #e0e0e0 !important;
    background: #fff;
    min-width: 1px;
    width: 1%;
    max-width: none;
    min-height: 145px;
    height: 145px;
    max-height: 145px;
    box-sizing: border-box;
    padding: 10px;
    vertical-align: top;
    position: relative;
    transition: none;
    box-shadow: none;
    outline: none;
    margin: 0;
    overflow: hidden;
}
@media (max-width: 1400px) {
  .fc .fc-daygrid-day { min-height: 90px; height: 90px; max-height: 90px; }
}
@media (max-width: 1200px) {
  .fc .fc-daygrid-day { min-height: 70px; height: 70px; max-height: 70px; }
}
@media (max-width: 900px) {
  .fc .fc-daygrid-day { min-height: 50px; height: 50px; max-height: 50px; }
}
@media (max-width: 640px) {
  .fc .fc-daygrid-day {
    height: 56px;
    min-height: 56px;
    max-height: 56px;
  }
  .fc .fc-daygrid-day-frame {
    height: 56px;
    min-height: 56px;
    padding: 0;
  }
  .fc .fc-daygrid-day-number {
    font-size: 0.95rem;
    margin: 6px 0 0 0;
  }
  .fc .fc-daygrid-day .kegiatan-info {
    margin-top: 6px;
  }
  .fc .fc-daygrid-day .kegiatan-info div {
    font-size: 10px !important;
  }
}
.fc .fc-daygrid-day-frame {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: flex-start;
  height: 110px;
  min-height: 110px;
  padding: 0;
}
.fc .fc-daygrid-day {
  height: 110px;
  min-height: 110px;
  max-height: 110px;
  box-sizing: border-box;
}
.fc .fc-daygrid-day-number {
  font-size: 1.35rem;
  font-weight: 700;
  color: #22223B;
  margin: 16px 0 0 0;
  padding: 0;
  background: none;
  z-index: 2;
  position: relative;
  text-align: center;
  width: 100%;
  display: block;
  line-height: 1.1;
}
.fc .fc-daygrid-day .kegiatan-info {
  margin-top: 24px;
}
.fc .fc-toolbar-title { font-size: 1.3rem; font-weight: 700; color: #22223B; }
/* Kalender kotak tebal ala kalender dinding Jawa/Bali */
.fc .fc-daygrid-day {
  background: #fff;
  border: 2px solid #bdbdbd;
  border-radius: 0;
  min-height: 90px;
  height: 90px;
  padding: 0;
  vertical-align: top;
  position: relative;
  text-align: center;
  box-sizing: border-box;
  transition: none;
}
.fc .fc-daygrid-day:last-child {
  border-right: 2px solid #bdbdbd;
}
.fc .fc-daygrid-day.fc-day-other {
  background: #f5f5f5;
  color: #cbd5e1;
}
.fc .fc-daygrid-day-number {
  font-size: 1.15rem;
  font-weight: 700;
  color: #22223B;
  margin: 0 auto;
  padding: 10px 0 0 0;
  background: none;
  z-index: 2;
  position: relative;
  text-align: center;
  width: 100%;
  display: flex;
  align-items: flex-start;
  justify-content: center;
}
.fc .fc-col-header-cell {
  background: #fff;
  border: 2px solid #bdbdbd;
  border-bottom: 2px solid #bdbdbd;
  font-family: 'Poppins', 'Segoe UI', sans-serif;
  font-weight: 700;
  color: #4b5563;
  font-size: 1.15rem;
  padding: 16px 0 12px 0;
  letter-spacing: 0.01em;
  text-align: center;
}
.fc .fc-scrollgrid {
  border-radius: 0 !important;
  background: none !important;
  box-shadow: none !important;
  border: none !important;
}
.fc .fc-daygrid-day:focus {
  outline: none;
  box-shadow: none;
}
.fc .fc-daygrid-event {
  background: none !important;
  border: none !important;
  box-shadow: none !important;
  font-size: 0.97rem;
  font-family: 'Poppins', 'Segoe UI', sans-serif;
  font-weight: 500;
  margin: 0 0 0 0;
  padding: 0 0 0 0;
  line-height: 1.5;
  min-height: unset;
  border-radius: 0;
  text-align: left;
}
.fc .fc-daygrid-day.fc-day-today {
  background: #e3f0ff !important;
  border: 2px solid #2563eb !important;
}
@media (max-width: 900px) {
  .fc .fc-daygrid-day { min-height: 60px; height: 60px; }
}
@media (max-width: 640px) {
  .fc .fc-daygrid-day { min-height: 38px; height: 38px; }
  .fc .fc-col-header-cell { font-size: 1rem; padding: 8px 0 6px 0; }
  .fc .fc-daygrid-day-number { font-size: 0.92rem; padding: 4px 0 0 0; }
}

/* Sembunyikan baris ke-6 pada grid kalender */
.fc .fc-daygrid-body tr:nth-child(6) {
  display: none !important;
}
</style>
@endpush
<!-- Card hanya untuk navigasi dan tombol view -->
<div class="kalender-card-utama mx-auto" style="max-width:1150px;min-width:0;width:100%;">
    <div class="calendar-header-responsive px-4 md:px-8 py-1 min-h-[44px]" style="min-width:0;">
        <div class="calendar-nav-title flex items-center gap-1 mb-2 mb-md-0">
            <button class="bg-white border border-[#E5E7EB] rounded-full w-8 h-8 flex items-center justify-center text-[#22223B] transition shadow-sm" id="calendar-prev">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M15 19l-7-7 7-7"/></svg>
            </button>
            <span id="calendar-title" class="font-bold text-[#22223B] text-base md:text-lg ml-2 mr-1" style="font-family:'Poppins',sans-serif;"></span>
            <button class="bg-white border border-[#E5E7EB] rounded-full w-8 h-8 flex items-center justify-center text-[#22223B] transition shadow-sm ml-1" id="calendar-next">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 5l7 7-7 7"/></svg>
            </button>
            <button class="text-blue-600 text-sm font-semibold hover:underline bg-transparent ml-3 px-0 py-0" id="calendar-today" style="min-width:48px;">Hari Ini</button>
        </div>

    </div>
</div>
<!-- Kalender langsung di bawah header, card bawah benar-benar menyatu tanpa sisa ruang -->
<div class="kalender-card-calendar mx-auto" style="max-width:1150px;min-width:0;width:100%;padding:0;margin-top:0;margin-bottom:80px;">
    <div id="calendar" style="width:100%;height:100%;min-width:0;"></div>
</div>
<!-- Konten bawah kalender, samakan lebar dan rata tengah -->
<!-- Jika ada konten bawah, gunakan struktur berikut agar pas dengan card kalender -->
<!--
<div class="kalender-card-calendar mt-[-24px] mb-10 mx-auto" style="max-width: 1280px; min-width:0; border-radius:0 0 24px 24px; border-top:none;">
    ...konten bawah di sini...
</div>
-->
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/locales-all.global.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    var calendarEl = document.getElementById('calendar');
    var calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        locale: 'id',
        headerToolbar: false, 
        height: 'auto',
        events: '/api/agenda-events',
        loading: function(bool) {
            if(bool) {
                document.getElementById('calendar').style.opacity = '0.5';
            } else {
                document.getElementById('calendar').style.opacity = '1';
            }
        },
        eventClick: function(info) {
            // Tampilkan detail agenda
            const event = info.event;
            const props = event.extendedProps;
            
            let detailHtml = `
                <div style="max-width: 400px;">
                    <h3 style="margin: 0 0 10px 0; color: #1565C0; font-size: 16px;">${event.title}</h3>
                    <div style="font-size: 14px; line-height: 1.5;">
                        <p><strong>Tanggal:</strong> ${new Date(event.start).toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' })}</p>
                        <p><strong>Waktu:</strong> ${props.jam || 'Tidak ditentukan'}</p>
                        ${props.bidang ? `<p><strong>Bidang:</strong> ${props.bidang}</p>` : ''}
                        ${props.lokasi ? `<p><strong>Lokasi:</strong> ${props.lokasi}</p>` : ''}
                        ${props.deskripsi ? `<p><strong>Deskripsi:</strong> ${props.deskripsi}</p>` : ''}
                    </div>
                </div>
            `;
            
            alert(detailHtml.replace(/<[^>]*>/g, '\n').replace(/\n+/g, '\n'));
        },
        datesSet: function(info) {
            var title = calendar.view.title;
            document.getElementById('calendar-title').textContent = title;
        },
        eventContent: function(arg) {
            // Hitung jumlah event pada hari ini
            const events = arg.view.calendar.getEvents().filter(e => {
                return e.start && arg.date &&
                    e.start.getFullYear() === arg.date.getFullYear() &&
                    e.start.getMonth() === arg.date.getMonth() &&
                    e.start.getDate() === arg.date.getDate();
            });
            if (events.length > 0) {
                return {
                    html: `<div style='width:100%;text-align:center;'>
                        <div style='font-size:13px;font-weight:600;color:#2563eb;'>Ada ${events.length} kegiatan</div>
                        <div style='font-size:11px;color:#888;margin-top:2px;'>Klik untuk detail</div>
                    </div>`
                };
            } else {
                return { html: "" };
            }
        },
        dayCellContent: function(arg) {
            // Hitung jumlah event pada hari ini
            const events = arg.view.calendar.getEvents().filter(e => {
                return e.start && arg.date &&
                    e.start.getFullYear() === arg.date.getFullYear() &&
                    e.start.getMonth() === arg.date.getMonth() &&
                    e.start.getDate() === arg.date.getDate();
            });
            let html = `<div style='display:flex;flex-direction:column;align-items:center;'>

                <div style='font-size:1.35rem;font-weight:700;color:#22223B;text-align:center;'>${arg.dayNumberText}</div>`;
            if (events.length > 0) {
                html += `<div class='kegiatan-info' style='width:100%;text-align:center;'>
                    <div style='font-size:13px;font-weight:600;color:#2563eb;'>Ada ${events.length} kegiatan</div>
                    <div style='font-size:11px;color:#888;margin-top:2px;'>Klik untuk detail</div>
                </div>`;
            }
            html += `</div>`;
            return { html };
        },
        dayCellDidMount: function(arg) {
            // Hitung jumlah event pada hari ini
            const events = arg.view.calendar.getEvents().filter(e => {
                return e.start && arg.date &&
                    e.start.getFullYear() === arg.date.getFullYear() &&
                    e.start.getMonth() === arg.date.getMonth() &&
                    e.start.getDate() === arg.date.getDate();
            });
            if (events.length > 0) {
                arg.el.style.cursor = 'pointer';
                arg.el.onclick = function(e) {
                    e.stopPropagation();
                    let html = `<div style='max-width:400px;'>`;
                    html += `<h3 style='margin:0 0 10px 0;color:#1565C0;font-size:16px;'>Detail Kegiatan (${events.length})</h3>`;
                    html += `<ul style='font-size:14px;line-height:1.5;padding-left:18px;'>`;
                    events.forEach(ev => {
                        html += `<li><b>${ev.title}</b>`;
                        if(ev.extendedProps && ev.extendedProps.jam) html += ` - ${ev.extendedProps.jam}`;
                        if(ev.extendedProps && ev.extendedProps.lokasi) html += `<br><span style='color:#888;'>Lokasi: ${ev.extendedProps.lokasi}</span>`;
                        if(ev.extendedProps && ev.extendedProps.deskripsi) html += `<br><span style='color:#888;'>${ev.extendedProps.deskripsi}</span>`;
                        html += `</li>`;
                    });
                    html += `</ul>`;
                    html += `</div>`;
                    // Simple popup
                    const popup = document.createElement('div');
                    popup.innerHTML = `<div style='position:fixed;top:0;left:0;width:100vw;height:100vh;z-index:9999;background:rgba(0,0,0,0.25);display:flex;align-items:center;justify-content:center;'>
                        <div style='background:#fff;padding:24px 32px;border-radius:12px;box-shadow:0 8px 32px rgba(30,42,90,0.13);position:relative;'>
                            <button id='close-popup' style='position:absolute;top:8px;right:12px;font-size:18px;background:none;border:none;cursor:pointer;'>&times;</button>
                            ${html}
                        </div>
                    </div>`;
                    document.body.appendChild(popup);
                    document.getElementById('close-popup').onclick = function() {
                        popup.remove();
                    };
                    // Tutup popup jika klik di luar
                    popup.onclick = function(ev) {
                        if(ev.target === popup.firstChild) {
                            popup.remove();
                        }
                    };
                };
            }
        },
    });
    calendar.render();
    document.getElementById('calendar-prev').onclick = function() { calendar.prev(); };
    document.getElementById('calendar-next').onclick = function() { calendar.next(); };
    document.getElementById('calendar-today').onclick = function() { calendar.today(); };
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // View buttons removed - calendar stays in default month view
});
</script>
@endpush
