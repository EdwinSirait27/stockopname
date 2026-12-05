/* Stock Opname UI helpers: status labels, Indonesian table text, a quiet toast. Display only; no request logic lives here. */
(function (window) {
    'use strict';

    var STATUS = {
        'DRAFT':     { cls: 'draft',     icon: 'fa-pen',            label: 'Draft' },
        'COUNTING':  { cls: 'counting',  icon: 'fa-barcode',        label: 'Sedang dihitung' },
        'REQ PRINT': { cls: 'req-print', icon: 'fa-hourglass-half', label: 'Minta cetak' },
        'PRINTED':   { cls: 'printed',   icon: 'fa-print',          label: 'Sudah dicetak' },
        'APPROVED':  { cls: 'approved',  icon: 'fa-check',          label: 'Disetujui' },
        'POSTED':    { cls: 'posted',    icon: 'fa-check-double',   label: 'Posted' },
        'CANCELED':  { cls: 'canceled',  icon: 'fa-ban',            label: 'Dibatalkan' }
    };

    function escapeHtml(value) {
        return String(value == null ? '' : value)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
    }

    /* Returns the label markup for a status code; the raw code stays in the title for search and support. */
    function statusBadge(status) {
        var key = String(status || '').trim().toUpperCase();
        if (!key) return '<span class="so-status">-</span>';
        var s = STATUS[key] || { cls: 'draft', icon: 'fa-circle-info', label: key };
        return '<span class="so-status so-status--' + s.cls + '" title="Status: ' + escapeHtml(key) + '">' +
            '<i class="fas ' + s.icon + '" aria-hidden="true"></i>' + escapeHtml(s.label) + '</span>';
    }

    /* DataTables column render: label on screen, the raw value for sorting and filtering. */
    function statusRender(data, type) {
        return type === 'display' ? statusBadge(data) : data;
    }

    var toastTimer;
    function notify(message, kind) {
        var el = document.getElementById('so-toast');
        if (!el) {
            el = document.createElement('div');
            el.id = 'so-toast';
            el.setAttribute('role', 'status');
            el.setAttribute('aria-live', 'polite');
            document.body.appendChild(el);
        }
        var icon = kind === 'error' ? 'fa-circle-exclamation' : (kind === 'success' ? 'fa-circle-check' : 'fa-circle-info');
        el.className = 'so-toast' + (kind ? ' so-toast--' + kind : '');
        el.innerHTML = '<i class="fas ' + icon + '" aria-hidden="true"></i><span>' + escapeHtml(message) + '</span>';
        void el.offsetWidth;
        el.classList.add('is-visible');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(function () { el.classList.remove('is-visible'); }, kind === 'error' ? 6000 : 3200);
    }

    var LANGUAGE = {
        processing: '<span class="so-loading"><i class="fas fa-circle-notch" aria-hidden="true"></i>Memuat data…</span>',
        search: '',
        searchPlaceholder: 'Cari di tabel ini…',
        lengthMenu: 'Tampilkan _MENU_ baris',
        info: 'Baris _START_ sampai _END_ dari _TOTAL_',
        infoEmpty: 'Belum ada data',
        infoFiltered: '(disaring dari _MAX_ baris)',
        zeroRecords: 'Tidak ada data yang cocok dengan pencarian ini.',
        emptyTable: 'Belum ada data untuk ditampilkan.',
        loadingRecords: 'Memuat data…',
        paginate: { first: 'Awal', last: 'Akhir', next: 'Berikutnya', previous: 'Sebelumnya' },
        aria: { sortAscending: ': urutkan naik', sortDescending: ': urutkan turun' }
    };

    function applyTableDefaults() {
        var $ = window.jQuery;
        if (!$ || !$.fn || !$.fn.dataTable) return false;
        $.extend(true, $.fn.dataTable.defaults, { language: LANGUAGE, autoWidth: false });
        /* A failed load says so in the table instead of a browser alert. */
        $.fn.dataTable.ext.errMode = function (settings) {
            var $table = $(settings.nTable);
            var cols = $table.find('thead th').length || 1;
            $table.find('tbody').html('<tr><td colspan="' + cols + '" class="dataTables_empty so-table-error">' +
                'Data gagal dimuat. Periksa koneksi lalu muat ulang halaman.</td></tr>');
            $table.closest('.dataTables_wrapper').find('.dataTables_processing').hide();
        };
        /* Every search box gets a label for screen readers. */
        $(document).on('init.dt', function (e, settings) {
            $(settings.nTableWrapper).find('.dataTables_filter input').attr('aria-label', 'Cari di tabel');
        });
        return true;
    }

    window.SO = {
        statusBadge: statusBadge,
        statusRender: statusRender,
        notify: notify,
        escapeHtml: escapeHtml,
        language: LANGUAGE,
        applyTableDefaults: applyTableDefaults
    };

    applyTableDefaults();
})(window);
