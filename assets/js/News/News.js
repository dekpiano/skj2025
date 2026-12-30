// Helper function to determine the correct base path for API calls
function getApiBasePath() {
    if (typeof BASE_URL !== 'undefined' && BASE_URL) {
        return BASE_URL.endsWith('/') ? BASE_URL : BASE_URL + '/';
    }
    // Fallback if BASE_URL is not globally declared
    return ($('#grid').length > 0) ? '' : '../';
}

// --- Reusable Search Suggestions Function ---
function setupSearchSuggestions(inputId, listId) {
    const searchInput = $(inputId);
    const suggestionsList = $(listId);
    const form = searchInput.closest('form'); // Get the parent form

    let pending;
    form.on('submit', () => {
        if (pending) pending.abort();
        suggestionsList.hide();
    });
    searchInput.on('input', function() {
        if (pending) pending.abort();
        const searchTerm = $(this).val().trim();
        if (searchTerm.length > 2) {
            pending = $.ajax({
                url: getApiBasePath() + 'news-suggestions',
                type: 'GET',
                data: { term: searchTerm },
                dataType: 'json',
                success: function(data) {
                    suggestionsList.empty();
                    if (data && data.length > 0) {
                        data.forEach(item => {
                            const detailUrl = item.detail_url || (getApiBasePath() + `News/Detail/${item.news_id}`);
                            suggestionsList.append($('<a>', {href: detailUrl, class: 'list-group-item list-group-item-action'}).text(item.news_short_title || item.news_topic));
                        });
                        suggestionsList.show();
                    } else {
                        suggestionsList.hide();
                    }
                },
                error: function() {
                    suggestionsList.hide();
                }
            });
        } else {
            suggestionsList.hide();
        }
    });

    // Hide suggestions when clicking outside the form
    $(document).on('click', function(e) {
        if (!$(e.target).closest(form).length) {
            suggestionsList.hide();
        }
    });
}

function storyCard(item, featured) {
    const pinned = Number(item.news_pinned) === 1;
    const title = item.news_short_title || (item.news_topic || '').replace(/^ประกาศโรงเรียน.{1,90}?เรื่อง\s*/, '');
    const card = $('<a>', { class: 'hub-story', href: item.detail_url, title: item.news_topic });
    const image = $('<img>', { alt: '', loading: featured ? 'eager' : 'lazy' });
    image.one('error', () => image.attr('src', getApiBasePath() + 'uploads/logoSchool/LogoSKJ_4.png').css('object-fit', 'contain'));
    image.on('load', () => {
        if (image[0].naturalHeight <= image[0].naturalWidth) return;
        const poster = $('<a>', {
            class: 'hub-poster', href: image.attr('src'), 'data-lightbox': 'cover-' + item.news_id,
            'aria-label': 'ขยายภาพ ' + title
        }).append(image, '<i class="bi bi-zoom-in" aria-hidden="true"></i>');
        const excerpt = item.news_summary || item.news_excerpt;
        if (excerpt && !title.includes(excerpt)) {
            body.find('h3').after($('<p>').text(excerpt));
        }
        if (!featured) body.append('<span class="hub-action">อ่านรายละเอียด →</span>');
        card.removeClass('hub-story').addClass('hub-copy');
        card.wrap('<article class="hub-story is-portrait"></article>').before(poster);
        card.parent()[0].style.setProperty('--poster-ratio', image[0].naturalWidth / image[0].naturalHeight);
    });
    card.toggleClass('is-notice', /ประกาศ|รับสมัคร/.test(item.news_category));
    const body = $('<div class="hub-body">');
    const tag = $('<span class="hub-tag">').toggleClass('pinned', pinned);
    tag.text(pinned ? 'ประกาศสำคัญ' : item.news_category || 'ข่าวประชาสัมพันธ์');
    if (pinned) tag.prepend('<i class="bi bi-pin-angle-fill me-1"></i>');
    const meta = $('<div class="hub-meta">').append(
        $('<span>').text(item.formatted_date).prepend('<i class="bi bi-calendar3 me-2"></i>'),
        $('<span>').text(Number(item.news_view || 0).toLocaleString() + ' ครั้ง').prepend('<i class="bi bi-eye me-2"></i>')
    );
    body.append(tag, $('<h3>').text(title), meta);
    if (featured) body.append('<span class="hub-action">อ่านรายละเอียด →</span>');
    image.attr('src', item.news_img_url);
    return card.append(image, body);
}

function setupNewsHub() {
    const grid = $('#grid');
    const more = $('#hubMore');
    const status = $('#hubStatus');
    const filters = $('.hub-filters button');
    let category = '';
    let search = $('#searchInput').val().trim();
    let page = 0;
    let request;

    function load(reset = false) {
        if (request) request.abort();
        if (reset) {
            page = 0;
            grid.empty();
            $('#hubFeatured').empty();
        }
        more.prop('hidden', true);
        status.text('กำลังโหลดข่าวสาร…');
        request = $.getJSON(getApiBasePath() + 'News/loadMoreNews', {page: page + 1, search, category})
            .done(data => {
                page++;
                const feature = !search && !category && page === 1 && data.items.length > 1;
                data.items.forEach((item, i) => {
                    const lead = feature && i === 0;
                    (lead ? $('#hubFeatured') : grid).append(storyCard(item, lead));
                });
                status.text(data.pager.total ? '' : 'ไม่พบข่าว ลองเปลี่ยนคำค้นหรือหมวดหมู่');
                more.text('โหลดข่าวเพิ่มเติม').prop('hidden', page >= data.pager.lastPage);
            })
            .fail((xhr, reason) => {
                if (reason === 'abort') return;
                status.text('โหลดข่าวไม่สำเร็จ');
                more.text('ลองอีกครั้ง').prop('hidden', false);
            });
    }

    filters.on('click', function () {
        filters.attr('aria-pressed', 'false');
        $(this).attr('aria-pressed', 'true');
        category = this.dataset.category;
        load(true);
    });
    $('.hub-heading button').on('click', function () {
        $('.hub-heading button').attr('aria-pressed', 'false');
        $(this).attr('aria-pressed', 'true');
        grid.toggleClass('is-list', this.dataset.layout === 'list');
    });
    $('#searchForm').on('submit', event => {
        event.preventDefault();
        $('#suggestions-list').hide();
        search = $('#searchInput').val().trim();
        const url = new URL(location.href);
        if (search) url.searchParams.set('search', search);
        else url.searchParams.delete('search');
        history.replaceState(null, '', url);
        load(true);
    });
    more.on('click', () => load());
    load();
}

$(function () {
    if ($('.news-hub').length) {
        setupSearchSuggestions('#searchInput', '#suggestions-list');
        setupNewsHub();
    }
    if ($('#sidebarSearchInput').length) {
        setupSearchSuggestions('#sidebarSearchInput', '#sidebar-suggestions-list');
    }
});
