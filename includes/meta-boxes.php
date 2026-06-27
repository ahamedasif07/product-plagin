<?php
/**
 * Meta Boxes for ventech_product CPT
 * - Product Details (code, construction, finish, applications, mounting)
 * - Performance Table (dynamic rows)
 * - Options & Accessories
 * - PDF Upload
 */

add_action( 'add_meta_boxes', 'ventech_add_product_meta_boxes' );
function ventech_add_product_meta_boxes() {
    add_meta_box(
        'ventech_product_details',
        'Product Details',
        'ventech_product_details_cb',
        'ventech_product',
        'normal',
        'high'
    );
    add_meta_box(
        'ventech_product_options',
        'Product Options & Accessories',
        'ventech_product_options_cb',
        'ventech_product',
        'normal',
        'default'
    );
    add_meta_box(
        'ventech_performance_table',
        'Performance Table',
        'ventech_performance_table_cb',
        'ventech_product',
        'normal',
        'default'
    );
    add_meta_box(
        'ventech_product_pdfs',
        'Product Documents (PDF)',
        'ventech_product_pdfs_cb',
        'ventech_product',
        'side',
        'default'
    );
}

// ─── Product Details ─────────────────────────────────────────────────────────
function ventech_product_details_cb( $post ) {
    wp_nonce_field( 'ventech_save_meta', 'ventech_meta_nonce' );
    $fields = [
        'product_code'    => 'Product Code',
        'construction'    => 'Construction',
        'finish'          => 'Finish',
        'applications'    => 'Applications',
        'mounting'        => 'Mounting',
        'size_note'       => 'Size / Note (e.g. 600 × 90 mm)',
    ];
    echo '<table class="form-table ventech-meta-table">';
    foreach ( $fields as $key => $label ) {
        $val = get_post_meta( $post->ID, '_ventech_' . $key, true );
        echo '<tr>';
        echo '<th><label for="ventech_' . esc_attr( $key ) . '">' . esc_html( $label ) . '</label></th>';
        echo '<td><input type="text" id="ventech_' . esc_attr( $key ) . '" name="ventech_' . esc_attr( $key ) . '" value="' . esc_attr( $val ) . '" class="large-text" /></td>';
        echo '</tr>';
    }
    echo '</table>';
}

// ─── Options & Accessories ───────────────────────────────────────────────────
function ventech_product_options_cb( $post ) {
    $options     = get_post_meta( $post->ID, '_ventech_options', true );
    $accessories = get_post_meta( $post->ID, '_ventech_accessories', true );
    ?>
    <p>
        <label><strong>Options</strong> (one per line, e.g. <em>Design: Removable Core, Hinged Type</em>)</label><br>
        <textarea name="ventech_options" rows="5" style="width:100%"><?php echo esc_textarea( $options ); ?></textarea>
    </p>
    <p>
        <label><strong>Accessories</strong> (comma separated)</label><br>
        <textarea name="ventech_accessories" rows="3" style="width:100%"><?php echo esc_textarea( $accessories ); ?></textarea>
    </p>
    <?php
}

// ─── Performance Table ───────────────────────────────────────────────────────
function ventech_performance_table_cb( $post ) {
    $rows    = get_post_meta( $post->ID, '_ventech_perf_rows', true );
    $headers = get_post_meta( $post->ID, '_ventech_perf_headers', true );

    if ( empty( $headers ) ) {
        $headers = [ 'Velocity (m/s)', 'Flow (l/s)', 'Pressure (Pa)', 'Throw min-max (m)', 'NC' ];
    }
    if ( empty( $rows ) ) {
        $rows = [];
    }
    ?>
    <p><strong>Table Column Headers</strong> (comma separated)</p>
    <input type="text" name="ventech_perf_headers" value="<?php echo esc_attr( implode( ', ', $headers ) ); ?>" class="large-text" />

    <p style="margin-top:16px"><strong>Performance Rows</strong></p>
    <table class="widefat" id="ventech-perf-table">
        <thead>
            <tr>
                <?php foreach ( $headers as $h ) : ?>
                    <th><?php echo esc_html( trim( $h ) ); ?></th>
                <?php endforeach; ?>
                <th>Remove</th>
            </tr>
        </thead>
        <tbody id="ventech-perf-tbody">
            <?php foreach ( $rows as $ri => $row ) : ?>
                <tr>
                    <?php foreach ( $row as $ci => $cell ) : ?>
                        <td><input type="text" name="ventech_perf_rows[<?php echo $ri; ?>][<?php echo $ci; ?>]" value="<?php echo esc_attr( $cell ); ?>" style="width:90px"/></td>
                    <?php endforeach; ?>
                    <td><button type="button" class="button ventech-remove-row">✕</button></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
    <p>
        <button type="button" class="button button-secondary" id="ventech-add-row">+ Add Row</button>
    </p>
    <input type="hidden" name="ventech_perf_col_count" id="ventech_perf_col_count" value="<?php echo count( $headers ); ?>" />

    <script>
    (function(){
        var count = <?php echo count( $headers ); ?>;
        document.getElementById('ventech-add-row').addEventListener('click', function(){
            var tbody = document.getElementById('ventech-perf-tbody');
            var rows  = tbody.querySelectorAll('tr').length;
            var tr    = document.createElement('tr');
            var html  = '';
            for(var i=0;i<count;i++){
                html += '<td><input type="text" name="ventech_perf_rows['+rows+']['+i+']" value="" style="width:90px"/></td>';
            }
            html += '<td><button type="button" class="button ventech-remove-row">✕</button></td>';
            tr.innerHTML = html;
            tbody.appendChild(tr);
        });
        document.getElementById('ventech-perf-table').addEventListener('click', function(e){
            if(e.target && e.target.classList.contains('ventech-remove-row')){
                e.target.closest('tr').remove();
            }
        });
    })();
    </script>
    <?php
}

// ─── PDF Documents ───────────────────────────────────────────────────────────
function ventech_product_pdfs_cb( $post ) {
    $pdfs = get_post_meta( $post->ID, '_ventech_pdfs', true );
    if ( empty( $pdfs ) ) $pdfs = [];
    ?>
    <div id="ventech-pdf-list">
        <?php foreach ( $pdfs as $i => $pdf ) : ?>
        <div class="ventech-pdf-entry" style="margin-bottom:8px;display:flex;gap:8px;align-items:center">
            <input type="text" name="ventech_pdf_labels[]" value="<?php echo esc_attr( $pdf['label'] ); ?>" placeholder="Label (e.g. Manual)" style="width:40%" />
            <input type="hidden" name="ventech_pdf_urls[]" value="<?php echo esc_attr( $pdf['url'] ); ?>" class="ventech-pdf-url-field" />
            <span class="ventech-pdf-filename"><?php echo esc_html( basename( $pdf['url'] ) ); ?></span>
            <button type="button" class="button ventech-upload-pdf">Upload PDF</button>
            <button type="button" class="button ventech-remove-pdf">✕</button>
        </div>
        <?php endforeach; ?>
    </div>
    <button type="button" class="button button-secondary" id="ventech-add-pdf">+ Add Document</button>

    <script>
    (function($){
        $(document).ready(function(){
            var frame;
            $(document).on('click', '.ventech-upload-pdf', function(e){
                e.preventDefault();
                var btn = $(this);
                frame = wp.media({ title: 'Select PDF', button: { text: 'Use this file' }, multiple: false });
                frame.on('select', function(){
                    var att = frame.state().get('selection').first().toJSON();
                    btn.siblings('.ventech-pdf-url-field').val(att.url);
                    btn.siblings('.ventech-pdf-filename').text(att.filename || att.url.split('/').pop());
                });
                frame.open();
            });
            $(document).on('click', '.ventech-remove-pdf', function(){
                $(this).closest('.ventech-pdf-entry').remove();
            });
            $('#ventech-add-pdf').on('click', function(){
                $('#ventech-pdf-list').append(`
                    <div class="ventech-pdf-entry" style="margin-bottom:8px;display:flex;gap:8px;align-items:center">
                        <input type="text" name="ventech_pdf_labels[]" value="" placeholder="Label" style="width:40%" />
                        <input type="hidden" name="ventech_pdf_urls[]" value="" class="ventech-pdf-url-field" />
                        <span class="ventech-pdf-filename"></span>
                        <button type="button" class="button ventech-upload-pdf">Upload PDF</button>
                        <button type="button" class="button ventech-remove-pdf">✕</button>
                    </div>`);
            });
        });
    })(jQuery);
    </script>
    <?php
}

// ─── Save all meta ───────────────────────────────────────────────────────────
add_action( 'save_post_ventech_product', 'ventech_save_product_meta' );
function ventech_save_product_meta( $post_id ) {
    if ( ! isset( $_POST['ventech_meta_nonce'] ) ) return;
    if ( ! wp_verify_nonce( $_POST['ventech_meta_nonce'], 'ventech_save_meta' ) ) return;
    if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) return;

    $text_fields = [ 'product_code', 'construction', 'finish', 'applications', 'mounting', 'size_note' ];
    foreach ( $text_fields as $field ) {
        if ( isset( $_POST[ 'ventech_' . $field ] ) ) {
            update_post_meta( $post_id, '_ventech_' . $field, sanitize_text_field( $_POST[ 'ventech_' . $field ] ) );
        }
    }

    if ( isset( $_POST['ventech_options'] ) ) {
        update_post_meta( $post_id, '_ventech_options', sanitize_textarea_field( $_POST['ventech_options'] ) );
    }
    if ( isset( $_POST['ventech_accessories'] ) ) {
        update_post_meta( $post_id, '_ventech_accessories', sanitize_textarea_field( $_POST['ventech_accessories'] ) );
    }

    // Performance headers
    if ( isset( $_POST['ventech_perf_headers'] ) ) {
        $headers = array_map( 'sanitize_text_field', explode( ',', $_POST['ventech_perf_headers'] ) );
        update_post_meta( $post_id, '_ventech_perf_headers', $headers );
    }

    // Performance rows
    if ( isset( $_POST['ventech_perf_rows'] ) && is_array( $_POST['ventech_perf_rows'] ) ) {
        $clean_rows = [];
        foreach ( $_POST['ventech_perf_rows'] as $row ) {
            $clean_row = array_map( 'sanitize_text_field', (array) $row );
            $clean_rows[] = $clean_row;
        }
        update_post_meta( $post_id, '_ventech_perf_rows', $clean_rows );
    }

    // PDFs
    if ( isset( $_POST['ventech_pdf_labels'] ) && isset( $_POST['ventech_pdf_urls'] ) ) {
        $labels = array_map( 'sanitize_text_field', $_POST['ventech_pdf_labels'] );
        $urls   = array_map( 'esc_url_raw', $_POST['ventech_pdf_urls'] );
        $pdfs   = [];
        foreach ( $labels as $i => $label ) {
            if ( ! empty( $urls[ $i ] ) ) {
                $pdfs[] = [ 'label' => $label, 'url' => $urls[ $i ] ];
            }
        }
        update_post_meta( $post_id, '_ventech_pdfs', $pdfs );
    }
}
