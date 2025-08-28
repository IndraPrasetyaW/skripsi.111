<?php
use yii\helpers\Url;

$this->title = "Kalender Booking - " . $lapangan->nama_lapangan;

// FullCalendar CSS & JS
$this->registerCssFile("https://cdn.jsdelivr.net/npm/fullcalendar@5.11.0/main.min.css");
$this->registerJsFile("https://cdn.jsdelivr.net/npm/fullcalendar@5.11.0/main.min.js", ['depends' => [\yii\web\JqueryAsset::class]]);

// Tambahan CSS modern dan responsive
$this->registerCss("
    body { 
        background: #f5f7fa; 
        font-family: 'Nunito', sans-serif; 
        margin: 0;
        padding: 0;
    }

    .calendar-container { 
        max-width: 900px; 
        margin: 0 auto; 
        padding: 20px; 
        padding-top: 140px; /* jarak navbar */
        background: #fff; 
        border-radius: 15px; 
        box-shadow: 0 10px 25px rgba(0,0,0,0.1); 
        position: relative;
        z-index: 1;
    }

    .calendar-container h2 { 
        text-align: center; 
        margin-bottom: 30px; 
        font-weight: 700; 
        color: #333; 
        font-size: 1.8rem;
    }

    #calendar { 
        border-radius: 10px; 
        overflow: hidden; 
    }

    .fc .fc-toolbar-title { 
        font-size: 1.3rem; 
        font-weight: 600; 
        color: #333; 
    }

    .fc .fc-button { 
        background-color: #007bff; 
        border: none; 
        color: #fff; 
        font-weight: 600; 
        border-radius: 5px; 
        padding: 5px 10px;
        font-size: 0.9rem;
    }

    .fc .fc-button:hover { 
        background-color: #0056b3; 
    }

    .fc .fc-daygrid-event { 
        border: none; 
        border-radius: 8px; 
        font-size: 0.85rem; 
        padding: 4px 6px; 
    }

    /* Responsive untuk mobile */
    @media (max-width: 768px) {
        .calendar-container { 
            padding: 15px; 
            padding-top: 120px;
        }

        .fc .fc-toolbar-title { 
            font-size: 1.1rem; 
        }

        .fc .fc-button { 
            padding: 4px 8px; 
            font-size: 0.8rem; 
        }

        #calendar {
            font-size: 0.85rem;
        }
    }

    @media (max-width: 480px) {
        .calendar-container { 
            padding: 10px; 
            padding-top: 100px;
        }

        .fc .fc-toolbar { 
            flex-wrap: wrap; 
        }

        .fc .fc-toolbar-chunk { 
            margin-bottom: 5px; 
        }

        .fc .fc-toolbar-title { 
            font-size: 1rem; 
        }

        .fc .fc-button { 
            font-size: 0.75rem; 
            padding: 3px 6px;
        }
    }
");
?>

<div class="calendar-container">
    <h2><?= \yii\helpers\Html::encode($this->title) ?></h2>
    <div id="calendar"></div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var calendarEl = document.getElementById('calendar');

        // Sesuaikan headerToolbar untuk mobile
        var headerToolbar = window.innerWidth <= 480
            ? { left: 'prev,next', center: 'title', right: 'dayGridMonth,listWeek' }
            : { left: 'prev,next today', center: 'title', right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek' };

        var calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            locale: 'id', // Bahasa Indonesia
            themeSystem: 'standard',
            headerToolbar: headerToolbar,
            buttonText: {
                today: 'Hari Ini',
                month: 'Bulan',
                week: 'Minggu',
                day: 'Hari',
                list: 'Agenda'
            },
            events: <?= json_encode($events) ?>,
            eventColor: '#FF5733',
            eventTextColor: '#fff',
            dayMaxEvents: true,
            height: 'auto',
            editable: false,
            selectable: false,
            nowIndicator: true
        });
        calendar.render();

        // Re-render saat resize untuk menyesuaikan header
        window.addEventListener('resize', function() {
            calendar.setOption('headerToolbar', window.innerWidth <= 480
                ? { left: 'prev,next', center: 'title', right: 'dayGridMonth,listWeek' }
                : { left: 'prev,next today', center: 'title', right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek' }
            );
        });
    });
</script>
