let token = $('meta[name="csrf-token"]').attr('content');
$('body').on('submit', "#ajaxSave", function (e) {
    e.preventDefault(); // avoid to execute the actual submit of the form.
    $('.error').hide();
    var form = $(this);
    var formData = $(this)[0];
    var url = form.attr('action');
    var method = form.data('method') || "POST";
    var fd = new FormData(formData);
    $.ajax({
        type: method,
        url: url,
        data: fd, // serializes the form's elements.
        dataType: "JSON",
        contentType: false,
        processData: false,
        beforeSend: function () {
            $('.error-msg').hide();
            $('.back-drop').fadeIn(100, 'linear');
            $('.loader').fadeIn(100, 'linear');
        },
        success: function (data) {
            if (data.status == 206) {
                $('.error-msg').removeClass('alert alert-success');
                $('.error-msg').html(data.message).addClass('alert alert-danger').show();
            }

            if (data.status == 207) {
                $('#ajaxSave').find(".error").remove();

                $.each(data.message, function (i, v) {
                    var error = '<div class="error">' + v + '</div>';
                    var split = i.split('.');
                    if (split[2]) {
                        var ind = split[0] + '[' + split[1] + ']' + '[' + split[2] + ']';
                        form.find("[name='" + ind + "']").parent().append(error);
                    }
                    else if (split[1]) {
                        let s = split[0];
                        if (tab == 1) {
                            et += '<li>' + v + '</li>';
                        }
                        else {
                            form.find("[name='" + s + "[]']").parent().append(error);

                            var ind = split[0] + '[' + split[1] + ']';
                            form.find("[name='" + ind + "']").parent().append(error);
                        }

                    }
                    else {
                        var ind = i;
                        form.find("[name='" + ind + "']").parent().append(error);
                        form.find("[name='" + ind + "[]']").parent().append(error);
                    }
                });
            }

            if (data.status == 200) {
                $('.error-msg').removeClass('alert alert-danger');
                $('.error-msg').html(data.message).addClass('alert alert-success').show();
                setTimeout(function () {
                    if (data.hasOwnProperty('url')) {
                        window.location.href = data.url;
                    }
                }, 2000);
            }
            /* For no reload window*/
            if (data.status == 201) {
                $('.error-msg').removeClass('alert alert-danger');
                $('.error-msg').html(data.message).addClass('alert alert-success').show();
            }
            setTimeout(function () {
                //console.log('error comes !');
                $('html, body').animate({ scrollTop: 0 }, 'slow');
                $('.back-drop').fadeOut(100, 'linear');
                $('.loader').fadeOut(100, 'linear');
            }, 200);
            //console.log(data); // show response from the php script.
        }
    });
});
var sortBy = ''; // Variable to store the current sort column
var sortOrder = '';

// Handle form submission for AJAX filtering
$('body').on('submit', "#ajaxFilter", function (e) {
    e.preventDefault(); // avoid to execute the actual submit of the form.
    var form = $(this);
    var formData = $(this)[0];
    var url = form.attr('action');
    var method = form.attr('method') || "POST";
    var fd = new FormData(formData);
    fd.append('filterTable', true);
    if (method.toLowerCase() == 'get') {
        let queryString = new URLSearchParams(fd).toString();
        url = url + '?' + queryString;
    }
    $.ajax({
        // serializes the form's elements.
        type: method,
        url: url,
        data: fd,
        contentType: false,
        processData: false,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        beforeSend: function () {
            $('.back-drop').fadeIn(100, 'linear');
            $('.loader').fadeIn(100, 'linear');
        },
        success: function (response) {
            $('#paginateTable').html(response);
            $("#keyword_search").val('');
            $('#pagination_limit').prop('selectedIndex', 1);
            sortableHeader();
            setTimeout(function () {
                //console.log('error comes !');
                $('html, body').animate({ scrollTop: 0 }, 'slow');
                $('.back-drop').fadeOut(100, 'linear');
                $('.loader').fadeOut(100, 'linear');
            }, 200);
        }
    });
});

// Function to handle sortable headers
function sortableHeader() {
    if (sortBy) {
        $(`.sortable-header[data-column="${sortBy}"]`).addClass(sortOrder);
        $(`.sortable-header.${sortOrder}[data-column="${sortBy}"] .thead_arrows`).addClass('opacity');
        $(`.sortable-header.${sortOrder}[data-column="${sortBy}"] .thead_arrows.${sortOrder}`).removeClass('opacity');
    }
    $('.sortable-header').on('click', function () {
        sortBy = $(this).data('column');
        sortOrder = $(this).hasClass('ASC') ? 'DESC' : 'ASC';
        $(this).toggleClass('ASC DESC');
        var url = $("#paginateTable").attr('data-url');
        var limit = $("#pagination_limit").val();
        var keyword = $("#keyword_search").val();
        var filtersObject = getExtraFilterObject();
        var data = {
            sortBy: sortBy,
            sortOrder: sortOrder,
            limit: limit,
            keyword: keyword,
            ...filtersObject
        };
        fetchPaginationData(url, data);
    });
}

// Function to fetch paginated data via AJAX
function fetchPaginationData(url, data = {}) {
    if ($("input[name='filter']")) {
        $("input[name='filter']").val(1);
    }
    $.ajax({
        url: url,
        type: 'GET',
        data: data,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        },
        success: function (response) {
            $('#paginateTable').html(response);
            sortableHeader();
            setTimeout(function () {
                //console.log('error comes !');
                $('.back-drop').fadeOut(100, 'linear');
                $('.loader').fadeOut(100, 'linear');
            }, 200);
        },
        error: function (xhr, status, error) {
            console.error(xhr.responseText);
        }
    });
}

if ($('#paginateTable').length) {
    ajaxPagination();
}

function ajaxPagination() {
    // Variable to store the current sort order
    var url = $("#paginateTable").attr('data-url');
    if (url) {
        var defaultCheck = $("#paginateTable").attr('data-default');
        if (defaultCheck) {
            var formData = $("#ajaxFilter")[0];
            var fd = new FormData(formData);

            let queryString = new URLSearchParams(fd).toString();
            url = url + '?' + queryString;
        }
        console.log(url);
        var keyword = $("#keyword_search").val();
        var filtersObject = getExtraFilterObject();
        var data = {
            keyword: keyword,
            ...filtersObject
        }
        fetchPaginationData(url, data);
    }
    // Function to handle keyword search
    $('body').on('keyup', '#keyword_search', function () {
        var limit = $("#pagination_limit").val();
        var keyword = $(this).val();
        var filtersObject = getExtraFilterObject();
        var data = {
            sortBy: sortBy,
            sortOrder: sortOrder,
            limit: limit,
            keyword: keyword,
            ...filtersObject
        };
        fetchPaginationData(url, data);
    });

    // Function to handle pagination limit change
    $('body').on('change', '#pagination_limit', function () {
        var limit = $(this).val();
        var keyword = $("#keyword_search").val();
        var filtersObject = getExtraFilterObject();
        var data = {
            sortBy: sortBy,
            sortOrder: sortOrder,
            limit: limit,
            keyword: keyword,
            ...filtersObject
        };
        fetchPaginationData(url, data);
    });

    // Function to handle pagination link clicks
    $('body').on('click', '.pagination a', function (event) {
        event.preventDefault();
        var limit = $("#pagination_limit").val();
        var keyword = $("#keyword_search").val();
        var page = $(this).attr('data-page');
        var filtersObject = getExtraFilterObject();
        var data = {
            sortBy: sortBy,
            sortOrder: sortOrder,
            limit: limit,
            keyword: keyword,
            page: page,
            ...filtersObject
        }
        $('.back-drop').fadeIn(100, 'linear');
        $('.loader').fadeIn(100, 'linear');
        fetchPaginationData(url, data);
    });
}

// Function to fetch and convert form data to key-value pairs
function getExtraFilterObject(formClass = "extra_filters") {
    let forms = document.getElementsByClassName(formClass);
    let formDataObject = {};
    for (let form of forms) {
        let formData = new FormData(form);
        formData.forEach((value, key) => {
            if (Object.prototype.hasOwnProperty.call(formDataObject, key)) {
                if (!Array.isArray(formDataObject[key])) {
                    formDataObject[key] = [formDataObject[key]];
                }
                formDataObject[key].push(value);
            } else {
                formDataObject[key] = value;
            }
        });
    }

    return formDataObject;
}
$('body').on('click', '.__delete', function (e) {
    if (confirm("Are you sure you want to delete this?")) {
        var url = $(this).attr('data-url');
        $.ajax({
            type: "POST",
            url: url,
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            beforeSend: function () {
                $('.back-drop').fadeIn(100, 'linear');
                $('.loader').fadeIn(100, 'linear');
            },
            success: function (data) {
                if (data.status) {
                    alert(data.message);
                    window.location.reload();
                } else {
                    alert(data.message);
                }
                setTimeout(function () {
                    $('.back-drop').fadeOut(100, 'linear');
                    $('.loader').fadeOut(100, 'linear');
                }, 200);
            }
        });
    }
    else {
        return false;
    }
});
$('.update_amount').on('change', function () {
    var totalAmount = 0;

    // Loop through selected options and get the data-amount attribute
    $(this).find('option:selected').each(function () {
        totalAmount += parseFloat($(this).data('amount'));
    });
    console.log(totalAmount);
    $('#total').text(totalAmount);
});
function select2Change(target, route, data, callback = null, selectedId = '') {

    $(target).html('');
    // $(target).select2();
    // $(target).selectpicker('refresh');

    data._token = token;
    $.ajax({
        type: 'POST',
        url: route,
        data: data,
        dataType: "json",
        success: function (data) {
            if (data.status) {
                $(target).html(data.options);
                if (selectedId != '') {
                    $(target + ' option[value=' + selectedId + ']').attr('selected', 'selected').trigger('change');
                }
                $(target).trigger('change');
                // $(target).selectpicker('refresh');

                if (typeof callback == 'function') {
                    callback(data);
                }
            }
        },
        error: function (err) {
            console.log('An error occurred.');
        }
    });
}
$('body').on('change', '.__select2_change', function (e) {
    let id = $(this).val();
    if (id != '') {
        let target = $(this).attr('data-target');
        let route = $(this).attr('data-route');
        let selectedId = '';
        if ($(this).attr('data-selected') !== undefined) {
            selectedId = $(this).attr('data-selected');
        }
        let data = { id: id };
        select2Change(target, route, data, null, selectedId);
    }
});
$(document).ready(function () {
    if ($("._add_c").val() != "") {
        $("._add_c").trigger('change');
    }
    if ($("._get_state").val() != "") {
        $("._get_state").trigger('change');
    }
});
$('body').on('click', '.__modal', function (e) {
    var method = "POST";
    let url = $(this).attr('data-url');
    let mTitle = $(this).attr('data-title');
    const $dynamicLoad = $("#dynamicLoad");

    $dynamicLoad.find('.modal-title').html(mTitle);

    var formData = {
        'id': 1,
        _token: token
    };

    $.ajax({
        type: method,
        url: url,
        data: formData,
        success: function (data) {
            $('#dynamicBody').html(data);
        }
    });
    $('#dynamicLoad').modal('show');
});
$('body').on('click', '.close', function (e) {
    $('#dynamicLoad').modal('hide');
});
$('body').on('click', '._change_status', function (e) {
    var status = $(this).val();
    if (status == 4) {
        $('._c_client').show();
    } else {
        $('._c_client').hide();
    }
});