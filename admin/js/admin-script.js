jQuery(document).ready(function ($) {
    // 1. Copy to Clipboard
    $('.ssl-copy-btn').on('click', function (e) {
        e.preventDefault();
        var $btn = $(this);
        var url = $btn.data('url');
        var originalText = $btn.html();

        if (navigator.clipboard && window.isSecureContext) {
            navigator.clipboard.writeText(url).then(showFeedback, showError);
        } else {
            // Fallback for older browsers or non-https localhost
            var $temp = $('<input>');
            $('body').append($temp);
            $temp.val(url).select();
            try {
                document.execCommand('copy');
                showFeedback();
            } catch (err) {
                showError();
            }
            $temp.remove();
        }

        function showFeedback() {
            $btn.html('<span class="dashicons dashicons-yes" style="font-size:16px;line-height:1.2;"></span> ' + shrikant_short_links_admin.copied);
            $btn.css('background-color', 'var(--ssl-success-light)');
            $btn.css('color', '#047857');
            setTimeout(function () {
                $btn.html(originalText);
                $btn.css('background-color', '');
                $btn.css('color', '');
            }, 1500);
        }

        function showError() {
            $btn.text('Failed');
            setTimeout(function () {
                $btn.html(originalText);
            }, 1500);
        }
    });

    // 2. AJAX Slug Availability Checker
    var $slugInput = $('#ssl_slug');
    var $feedback = $('#ssl_slug_feedback');
    var excludeId = $('#ssl_exclude_id').val() || 0;
    var checkTimeout;

    if ($slugInput.length) {
        $slugInput.on('input', function () {
            clearTimeout(checkTimeout);
            var slug = $(this).val().trim();

            if (!slug) {
                $feedback.hide().html('');
                return;
            }

            $feedback.show().removeClass('ssl-validation-success ssl-validation-error').addClass('ssl-help-text').text('Checking availability...');

            // Debounce the input check
            checkTimeout = setTimeout(function () {
                $.ajax({
                    url: shrikant_short_links_admin.ajax_url,
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        action: 'shrikant_short_links_check_slug_availability',
                        slug: slug,
                        exclude_id: excludeId,
                        nonce: shrikant_short_links_admin.nonce
                    },
                    success: function (response) {
                        if (response.success) {
                            $feedback.removeClass('ssl-help-text ssl-validation-error').addClass('ssl-validation-success').text('✓ Slug is available');
                        } else {
                            $feedback.removeClass('ssl-help-text ssl-validation-success').addClass('ssl-validation-error').text('✗ ' + response.data.message);
                        }
                    },
                    error: function () {
                        $feedback.removeClass('ssl-help-text ssl-validation-success').addClass('ssl-validation-error').text('Could not check availability.');
                    }
                });
            }, 400);
        });
    }

    // 3. Auto-Generate Slug
    $('#ssl_btn_generate').on('click', function (e) {
        e.preventDefault();
        var $btn = $(this);
        $btn.prop('disabled', true).text('Generating...');

        $.ajax({
            url: shrikant_short_links_admin.ajax_url,
            type: 'POST',
            dataType: 'json',
            data: {
                action: 'shrikant_short_links_generate_slug',
                nonce: shrikant_short_links_admin.nonce
            },
            success: function (response) {
                $btn.prop('disabled', false).text('Generate Random');
                if (response.success) {
                    $slugInput.val(response.data.slug).trigger('input');
                } else {
                    alert(response.data.message || shrikant_short_links_admin.error);
                }
            },
            error: function () {
                $btn.prop('disabled', false).text('Generate Random');
                alert(shrikant_short_links_admin.error);
            }
        });
    });

    // 4. Metabox Slug Generation & Checker (Using Event Delegation for Gutenberg/AJAX stability)
    $(document).on('input', '#ssl_post_slug', function () {
        var $metaboxSlugInput = $(this);
        var $metaboxFeedback = $('#ssl_post_slug_feedback');
        var $wrapper = $metaboxSlugInput.closest('.ssl-metabox-wrapper');
        var slug = $metaboxSlugInput.val().trim();

        if (!slug) {
            $metaboxFeedback.hide().html('');
            $('#ssl_metabox_active_card').hide();
            return;
        }

        // Update displayed active short link card dynamically
        var baseUrl = $wrapper.data('base-url') || '';
        var newUrl = baseUrl + slug;
        $('#ssl_metabox_active_url').attr('href', newUrl).text(newUrl);
        $('#ssl_metabox_copy_btn').attr('data-url', newUrl);
        $('#ssl_metabox_active_card').show();

        $metaboxFeedback.show().removeClass('ssl-validation-success ssl-validation-error').addClass('ssl-help-text').text('Checking...');

        // Debounce metabox availability checker
        if (window.sslPostCheckTimeout) {
            clearTimeout(window.sslPostCheckTimeout);
        }
        window.sslPostCheckTimeout = setTimeout(function () {
            $.ajax({
                url: shrikant_short_links_admin.ajax_url,
                type: 'POST',
                dataType: 'json',
                data: {
                    action: 'shrikant_short_links_check_slug_availability',
                    slug: slug,
                    exclude_id: 0,
                    nonce: shrikant_short_links_admin.nonce
                },
                success: function (response) {
                    if (response.success) {
                        $metaboxFeedback.removeClass('ssl-help-text ssl-validation-error').addClass('ssl-validation-success').text('✓ Available');
                    } else {
                        $metaboxFeedback.removeClass('ssl-help-text ssl-validation-success').addClass('ssl-validation-error').text('✗ ' + response.data.message);
                    }
                },
                error: function () {
                    $metaboxFeedback.removeClass('ssl-help-text ssl-validation-success').addClass('ssl-validation-error').text('Error.');
                }
            });
        }, 400);
    });

    $(document).on('click', '#ssl_btn_generate_post_slug', function (e) {
        e.preventDefault();
        var $btn = $(this);
        var $metaboxSlugInput = $('#ssl_post_slug');
        $btn.prop('disabled', true);

        $.ajax({
            url: shrikant_short_links_admin.ajax_url,
            type: 'POST',
            dataType: 'json',
            data: {
                action: 'shrikant_short_links_generate_slug',
                nonce: shrikant_short_links_admin.nonce
            },
            success: function (response) {
                $btn.prop('disabled', false);
                if (response.success) {
                    $metaboxSlugInput.val(response.data.slug).trigger('input');
                }
            },
            error: function () {
                $btn.prop('disabled', false);
            }
        });
    });

    // 5. Bulk Link Generator Handler
    var $bulkForm = $('#ssl-bulk-form');
    if ($bulkForm.length) {
        $bulkForm.on('submit', function (e) {
            e.preventDefault();
            
            var postType = $('#ssl_bulk_post_type').val();
            var slugRule = $('input[name="ssl_slug_rule"]:checked').val();
            var conflictHandling = $('input[name="ssl_conflict_handling"]:checked').val();
            var redirectType = $('#ssl_bulk_redirect_type').val();
            
            // Confirm overwrite
            if (conflictHandling === 'overwrite' && !confirm('Are you sure you want to overwrite existing short links? This cannot be undone.')) {
                return;
            }

            var $btn = $('#ssl_bulk_start');
            var $progressContainer = $('#ssl-bulk-progress-container');
            var $progressFill = $('#ssl-bulk-progress-fill');
            var $progressStatus = $('#ssl-bulk-progress-status');
            var $progressPercent = $('#ssl-bulk-progress-percent');
            var $progressDetails = $('#ssl-bulk-progress-details');

            // Lock form controls
            $btn.prop('disabled', true).text('Processing...');
            $bulkForm.find('input, select').prop('disabled', true);
            
            // Init progress components
            $progressContainer.fadeIn();
            $progressFill.css('width', '0%');
            $progressStatus.text('Starting process...');
            $progressPercent.text('0%');
            $progressDetails.html('Initializing connection...<br>');

            // Run recursive batch requester
            processBatch(0);

            function processBatch(offset) {
                $.ajax({
                    url: shrikant_short_links_admin.ajax_url,
                    type: 'POST',
                    dataType: 'json',
                    data: {
                        action: 'shrikant_short_links_bulk_generate_links',
                        post_type: postType,
                        slug_rule: slugRule,
                        conflict_handling: conflictHandling,
                        redirect_type: redirectType,
                        offset: offset,
                        nonce: shrikant_short_links_admin.nonce
                    },
                    success: function (response) {
                        if (response.success) {
                            var data = response.data;
                            var processed = data.next_offset;
                            var total = data.total_posts;
                            
                            var percent = total > 0 ? Math.min(100, Math.round((processed / total) * 100)) : 100;
                            
                            $progressFill.css('width', percent + '%');
                            $progressPercent.text(percent + '%');
                            $progressStatus.text('Processed ' + Math.min(processed, total) + ' / ' + total + ' posts');

                            // Append details to debug log console
                            if (data.details && data.details.length) {
                                $.each(data.details, function (i, detail) {
                                    $progressDetails.append(detail + '<br>');
                                });
                                $progressDetails.scrollTop($progressDetails[0].scrollHeight);
                            }

                            if (data.done || processed >= total) {
                                $progressDetails.append('<strong>Done! Bulk generation completed successfully.</strong><br>');
                                $progressDetails.scrollTop($progressDetails[0].scrollHeight);
                                $btn.text('Completed');
                                setTimeout(function() {
                                    $btn.prop('disabled', false).html('<span class="dashicons dashicons-image-rotate" style="margin-right: 5px; font-size: 16px; line-height: 1.3;"></span> Start Bulk Generation');
                                    $bulkForm.find('input, select').prop('disabled', false);
                                }, 2000);
                            } else {
                                // Request next batch
                                processBatch(data.next_offset);
                            }
                        } else {
                            $progressDetails.append('<span style="color:var(--ssl-danger)">Error: ' + response.data.message + '</span><br>');
                            resetFormOnError();
                        }
                    },
                    error: function () {
                        $progressDetails.append('<span style="color:var(--ssl-danger)">Network error while processing batch. Retrying in 2 seconds...</span><br>');
                        setTimeout(function() {
                            processBatch(offset);
                        }, 2000);
                    }
                });
            }

            function resetFormOnError() {
                $btn.prop('disabled', false).html('<span class="dashicons dashicons-image-rotate" style="margin-right: 5px; font-size: 16px; line-height: 1.3;"></span> Start Bulk Generation');
                $bulkForm.find('input, select').prop('disabled', false);
            }
        });
    }

    // 6. QR Code Modal (Pro)
    var $qrModal = $('#ssl_qr_modal');
    var $qrTarget = $('#ssl_qr_code_target');
    var $qrSubtitle = $('#ssl_qr_subtitle');
    var currentQrSlug = '';

    $(document).on('click', '.ssl-qr-trigger', function (e) {
        e.preventDefault();
        var $trigger = $(this);
        var url = $trigger.data('url');
        var slug = $trigger.data('slug');
        currentQrSlug = slug;

        // Clear target
        $qrTarget.html('');
        $qrSubtitle.html('Short URL: <code style="background:var(--ssl-gray-100);padding:2px 6px;border-radius:4px;">/' + slug + '</code>');

        // Configure social sharing links dynamically
        var whatsappUrl = 'https://api.whatsapp.com/send?text=' + encodeURIComponent('Check out this link: ' + url);
        var twitterUrl = 'https://twitter.com/intent/tweet?url=' + encodeURIComponent(url) + '&text=' + encodeURIComponent('Short link: /' + slug);
        var facebookUrl = 'https://www.facebook.com/sharer/sharer.php?u=' + encodeURIComponent(url);

        $('#ssl_share_whatsapp').attr('href', whatsappUrl);
        $('#ssl_share_twitter').attr('href', twitterUrl);
        $('#ssl_share_facebook').attr('href', facebookUrl);

        // Create new QR Code using loaded qrcode.js
        if (typeof QRCode !== 'undefined') {
            new QRCode(document.getElementById('ssl_qr_code_target'), {
                text: url,
                width: 160,
                height: 160,
                colorDark: '#0f172a',
                colorLight: '#ffffff',
                correctLevel: QRCode.CorrectLevel.H
            });
            $qrModal.css('display', 'flex').hide().fadeIn(200);
        } else {
            alert('QR Code generator library not loaded.');
        }
    });

    // Close triggers
    $('#ssl_qr_close, #ssl_qr_close_btn, #ssl_qr_modal').on('click', function (e) {
        if (e.target === this || $(this).attr('id') === 'ssl_qr_close' || $(this).attr('id') === 'ssl_qr_close_btn') {
            $qrModal.fadeOut(200);
        }
    });

    // Download QR Code PNG
    $('#ssl_qr_download').on('click', function (e) {
        e.preventDefault();
        var $img = $qrTarget.find('img');
        if ($img.length && $img.attr('src')) {
            var downloadLink = document.createElement('a');
            downloadLink.href = $img.attr('src');
            downloadLink.download = 'shortlink-' + currentQrSlug + '-qr-code.png';
            document.body.appendChild(downloadLink);
            downloadLink.click();
            document.body.removeChild(downloadLink);
        } else {
            var $canvas = $qrTarget.find('canvas');
            if ($canvas.length) {
                var dataUrl = $canvas[0].toDataURL('image/png');
                var downloadLink = document.createElement('a');
                downloadLink.href = dataUrl;
                downloadLink.download = 'shortlink-' + currentQrSlug + '-qr-code.png';
                document.body.appendChild(downloadLink);
                downloadLink.click();
                document.body.removeChild(downloadLink);
            } else {
                alert('QR Code image not generated yet.');
            }
        }
    });

    // 7. Help Accordion Toggle
    $('.ssl-help-accordion-title').on('click', function () {
        var $content = $(this).next('.ssl-help-accordion-content');
        var $icon = $(this).find('.dashicons');
        
        $('.ssl-help-accordion-content').not($content).slideUp(200);
        $('.ssl-help-accordion-title .dashicons').not($icon).removeClass('dashicons-arrow-up-alt2').addClass('dashicons-arrow-down-alt2');
        
        $content.slideToggle(200);
        if ($icon.hasClass('dashicons-arrow-down-alt2')) {
            $icon.removeClass('dashicons-arrow-down-alt2').addClass('dashicons-arrow-up-alt2');
        } else {
            $icon.removeClass('dashicons-arrow-up-alt2').addClass('dashicons-arrow-down-alt2');
        }
    });

    // 8. Analytics Charts Initialization
    var $timelineEl = $('#sslTimelineChart');
    if ($timelineEl.length && typeof Chart !== 'undefined') {
        var labels = JSON.parse($timelineEl.attr('data-labels') || '[]');
        var values = JSON.parse($timelineEl.attr('data-values') || '[]');
        
        var ctxTimeline = $timelineEl[0].getContext('2d');
        new Chart(ctxTimeline, {
            type: 'line',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Clicks',
                    data: values,
                    borderColor: '#4f46e5',
                    backgroundColor: 'rgba(79, 70, 229, 0.05)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.35,
                    pointBackgroundColor: '#4f46e5',
                    pointBorderColor: '#ffffff',
                    pointBorderWidth: 2,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { color: '#f1f5f9' },
                        ticks: { precision: 0 }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });

        // Helper to extract keys and values
        var getChartData = function($el) {
            var results = JSON.parse($el.attr('data-values') || '[]');
            var labels = [];
            var data = [];
            results.forEach(function(item) {
                labels.push(item.name || 'Direct/Unknown');
                data.push(parseInt(item.count));
            });
            return { labels: labels, data: data };
        };

        // Colors
        var colors = ['#4f46e5', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6'];

        // 2. Devices Chart
        var $devicesEl = $('#sslDevicesChart');
        if ($devicesEl.length) {
            var devicesData = getChartData($devicesEl);
            new Chart($devicesEl[0].getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: devicesData.labels,
                    datasets: [{
                        data: devicesData.data,
                        backgroundColor: colors
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'right' }
                    }
                }
            });
        }

        // 3. Browsers Chart
        var $browsersEl = $('#sslBrowsersChart');
        if ($browsersEl.length) {
            var browsersData = getChartData($browsersEl);
            new Chart($browsersEl[0].getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: browsersData.labels,
                    datasets: [{
                        data: browsersData.data,
                        backgroundColor: colors
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'right' }
                    }
                }
            });
        }

        // 4. OS Chart
        var $osEl = $('#sslOsChart');
        if ($osEl.length) {
            var osData = getChartData($osEl);
            new Chart($osEl[0].getContext('2d'), {
                type: 'doughnut',
                data: {
                    labels: osData.labels,
                    datasets: [{
                        data: osData.data,
                        backgroundColor: colors
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { position: 'right' }
                    }
                }
            });
        }
    }
});
