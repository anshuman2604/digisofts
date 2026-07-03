
(function() {
    function initScrollAnimations() {
        var elements = document.querySelectorAll('[data-animate]');
        elements.forEach(function(el) { el.classList.add('animate-hidden'); });

        var observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    var el = entry.target;
                    var delay = parseInt(el.getAttribute('data-delay') || '0', 10);
                    if (delay > 0) {
                        setTimeout(function() {
                            el.classList.remove('animate-hidden');
                            el.classList.add('animate-visible');
                        }, delay);
                    } else {
                        el.classList.remove('animate-hidden');
                        el.classList.add('animate-visible');
                    }
                    observer.unobserve(el);
                }
            });
        }, {
            threshold: 0.08,
            rootMargin: '0px 0px -40px 0px'
        });

        elements.forEach(function(el) { observer.observe(el); });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initScrollAnimations);
    } else {
        initScrollAnimations();
    }
})();

document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('a').forEach(function(a) {
        var href = a.getAttribute('href');
        if (href) {
            var parts = href.split('?');
            var path = parts[0];
            var query = parts[1] ? '?' + parts[1] : '';

            if (path.includes('contact.php') || path.includes('contact') || a.textContent.toLowerCase().includes('demo')) {
                var params = new URLSearchParams(query);
                var solution = params.get('solution');
                var product = params.get('product');
                var type = params.get('type');

                var topic = solution || product || type || "";
                if (topic || a.textContent.toLowerCase().includes('demo')) {
                    var topicName = "TallyPrime Solutions";
                    if (topic && topic !== "demo") {
                        topicName = topic.charAt(0).toUpperCase() + topic.slice(1);
                    }

                    var waText = 'Hi! I would like to request a demo for ' + topicName + '. Please provide more details.';
                    var waLink = 'https://api.whatsapp.com/send/?phone=919953003900&text=' + encodeURIComponent(waText);

                    a.setAttribute('href', waLink);
                    a.setAttribute('target', '_blank');
                    a.setAttribute('rel', 'noopener noreferrer');
                }
            }
        }
    });

    if (window.location.hostname === 'localhost' || window.location.hostname === '127.0.0.1') {
        return;
    }

    // === Client-Side Clean URL System ===
    // Step 1: Clean the browser address bar (strip .php from current URL)
    (function cleanAddressBar() {
        var loc = window.location;
        var path = loc.pathname;
        if (path.endsWith('.php')) {
            var cleanPath = path.slice(0, -4);
            if (cleanPath === '' || cleanPath === '/index') cleanPath = '/';
            var newUrl = cleanPath + loc.search + loc.hash;
            history.replaceState(null, '', newUrl);
        }
    })();

    // Step 2: Strip .php from all internal link hrefs (clean hover previews)
    // and store the real .php URL in a data attribute for navigation
    document.querySelectorAll('a').forEach(function(a) {
        var href = a.getAttribute('href');
        if (!href || !href.startsWith('/') || href.startsWith('//')) return;
        // Skip if already processed (e.g., WhatsApp links from above)
        if (a.getAttribute('target') === '_blank') return;

        var parts = href.split('?');
        var path = parts[0];
        var query = parts[1] ? '?' + parts[1] : '';
        var hash = '';
        var hashIdx = (path + query).indexOf('#');
        if (hashIdx !== -1) {
            hash = (path + query).slice(hashIdx);
            query = query.split('#')[0];
        }

        if (path.endsWith('.php')) {
            // Store the real .php path for click handler
            var realPath = path + query + hash;
            a.setAttribute('data-real-href', realPath);
            // Show clean URL
            var cleanPath = path.slice(0, -4);
            if (cleanPath === '' || cleanPath === '/index') cleanPath = '/';
            a.setAttribute('href', cleanPath + query + hash);
        }
    });

    // Step 3: Intercept clicks on cleaned links and navigate to real .php URL
    document.addEventListener('click', function(e) {
        var link = e.target.closest('a[data-real-href]');
        if (!link) return;

        // Skip if modifier keys are held (open in new tab etc.)
        if (e.ctrlKey || e.metaKey || e.shiftKey || e.altKey) {
            // For new tab, set the real href momentarily
            link.setAttribute('href', link.getAttribute('data-real-href'));
            setTimeout(function() {
                // Restore clean href after browser processes the click
                var real = link.getAttribute('data-real-href');
                var cleanPath = real.split('?')[0];
                var query = real.split('?')[1] ? '?' + real.split('?')[1] : '';
                if (cleanPath.endsWith('.php')) cleanPath = cleanPath.slice(0, -4);
                if (cleanPath === '' || cleanPath === '/index') cleanPath = '/';
                link.setAttribute('href', cleanPath + query);
            }, 100);
            return;
        }

        e.preventDefault();
        window.location.href = link.getAttribute('data-real-href');
    });
});