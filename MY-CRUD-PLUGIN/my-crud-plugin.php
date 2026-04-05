<?php
/**
 * Plugin Name: My CRUD Plugin
 * Description: A simple CRUD plugin for WordPress.
 * Version: 1.0.0
 * Author: Faris Elmasry
 */

if (!defined('ABSPATH')) {
    exit;
}

//this above lines of code just to configure the plugin inside the project 



//👌second part : add the pligin to the wordpress dashboard

add_action('admin_menu', 'my_crud_plugin_menu');
function my_crud_plugin_menu()
{
    add_menu_page(
        // page title 
        'CRUD System',
        // menu title 
        'CRUD Plugin',
        // capability 
        'manage_options',
        // menu slug 
        'my-crud-plugin',
        // callback function 
        'my_crud_plugin_admin_page',
        //Icon
        'dashicons-database',
        //position
        26

    );
}

function my_crud_plugin_admin_page()
{

    global $wpdb;


    if (isset($_POST['update_todo']) && isset($_GET['id'])) {



        $id = intval($_GET['id']);

        $title = sanitize_text_field($_POST['title']);
        $description = sanitize_textarea_field($_POST['description']);

        $wpdb->update(
            $wpdb->prefix . 'todo_crud_data',
            [
                'title' => $title,
                'description' => $description,
            ],
            ['id' => $id]
        );

        echo "<div class='notice notice-success'><p>Task updated successfully!</p></div>";


        echo "<script>window.location.href='?page=my-crud-plugin';</script>";
        exit;
    }
    // add
    if (isset($_POST['submit_todo'])) {
        $title = sanitize_text_field($_POST['title']);
        $description = sanitize_textarea_field($_POST['description']);

        $table_name = $wpdb->prefix . 'todo_crud_data';
        $wpdb->insert(
            $table_name,
            array(
                'title' => $title,
                'description' => $description,
                'status' => 0,
            )
        );
        echo "<div class='notice notice-success'><p>Task added successfully!</p></div>";
    }
    ?>
    <!-- delete -->
    <?php
    if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
        $id = intval($_GET['id']);
        $delete = $wpdb->delete($wpdb->prefix . 'todo_crud_data', array('id' => $id));
        if ($delete) {
            echo "<div class='notice notice-success'><p>Task deleted successfully!</p></div>";
        } else {
            echo "<div class='notice notice-error'><p>Failed to delete task!</p></div>";
        }
    }
    ?>
    <!-- complete -->
    <?php
    if (isset($_GET['action']) && $_GET['action'] == 'complete' && isset($_GET['id'])) {
        $id = intval($_GET['id']);
        $updated = $wpdb->update(
            $wpdb->prefix . 'todo_crud_data',
            array('status' => 1),
            array('id' => $id)
        );
        if ($updated !== false) {
            echo "<div class='notice notice-success'><p>Task marked as completed!</p></div>";
        }
    }
    ?>
    <!-- form logic -->
    <?php
    $edit_id = 0;
    $editing = false;
    $edit_desc = '';
    $edit_title = '';
    $edit_status = false;

    if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
        $edit_id = intval($_GET['id']);
        $result = $wpdb->get_row($wpdb->prepare("SELECT * FROM {$wpdb->prefix}todo_crud_data WHERE id = %d", $edit_id));
        if ($result) {
            $editing = true;
            $edit_title = $result->title;
            $edit_desc = $result->description;
            $edit_status = $result->status;
        }
    }
    ?>

    <!-- view to add/edit -->
    <div class="wrap">
        <h1>📝 <?php echo $editing ? 'Edit Task' : 'Todo Manager'; ?></h1>

        <div class="card" style="max-width:600px; padding:20px;">
            <form method="post">

                <table class="form-table">
                    <tr>
                        <th scope="row">
                            <label for="title">Title</label>
                        </th>
                        <td>
                            <input type="text" name="title" id="title" class="regular-text"
                                placeholder="Enter task title..." value="<?php echo esc_attr($edit_title); ?>" required>
                        </td>
                    </tr>

                    <tr>
                        <th scope="row">
                            <label for="description">Description</label>
                        </th>
                        <td>
                            <textarea style="min-height:50px ;" name="description" id="description" rows="4"
                                class="large-text" placeholder="Enter task details..."
                                required><?php echo esc_textarea($edit_desc); ?></textarea>
                        </td>
                    </tr>
                </table>

                <p>
                    <?php if ($editing): ?>
                        <button type="submit" name="update_todo" class="button button-primary">
                            ✏️ Update Task
                        </button>
                        <a href="?page=my-crud-plugin" class="button button-secondary">Cancel</a>
                    <?php else: ?>
                        <button type="submit" name="submit_todo" class="button button-primary">
                            ➕ Add New Task
                        </button>
                    <?php endif; ?>
                </p>

            </form>
        </div>
    </div>
    <?php

    // view to get the data 
    //fetch data in ASC order 
    $results = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}todo_crud_data ORDER BY id DESC");

    if ($results) {
        echo '<h2 style="margin-top:30px;">📋 Current Tasks</h2>';

        echo '<table class="wp-list-table widefat fixed striped">';
        echo '<thead>
            <tr>
                <th width="50">ID</th>
                <th>Title</th>
                <th>Description</th>
                <th width="120">Status</th>
                <th width="160">Created</th>
                <th width="180">Actions</th>
            </tr>
          </thead>';

        echo '<tbody>';

        foreach ($results as $result) {

            // Status UI
            $status = $result->status
                ? '<span style="color:green;font-weight:bold;">✅ Done</span>'
                : '<span style="color:orange;font-weight:bold;">⏳ Pending</span>';

            // Row Style for completed items
            $row_style = $result->status ? 'background-color: #f0f9f0; opacity: 0.8;' : '';

            echo '<tr style="' . $row_style . '">';
            echo '<td>' . esc_html($result->id) . '</td>';
            echo '<td><strong>' . esc_html($result->title) . '</strong></td>';
            echo '<td>' . esc_html($result->description) . '</td>';
            echo '<td>' . $status . '</td>';
            echo '<td>' . esc_html(date('Y-m-d H:i', strtotime($result->created_at))) . '</td>';

            echo '<td>
            <a class="button button-small" href="?page=my-crud-plugin&action=edit&id=' . $result->id . '">✏️ Edit</a>
            
            <a class="button button-small button-secondary" 
               href="?page=my-crud-plugin&action=complete&id=' . $result->id . '">
               ✔ Complete
            </a>

            <a class="button button-small button-link-delete" 
               href="?page=my-crud-plugin&action=delete&id=' . $result->id . '" 
               onclick="return confirm(\'Are you sure?\')">
               🗑 Delete
            </a>
        </td>';

            echo '</tr>';
        }

        echo '</tbody>';
        echo '</table>';
    } else {
        echo '<div class="notice notice-info"><p>📭 No tasks found</p></div>';
    }
}

//👌third part : create db :table 
register_activation_hook(__FILE__, 'my_crud_plugin_create_db');
function my_crud_plugin_create_db()
{
    global $wpdb;
    $table_name = $wpdb->prefix . 'todo_crud_data';
    $charset_collate = $wpdb->get_charset_collate();
    $sql = "CREATE TABLE $table_name (
    id mediumint(9) NOT NULL AUTO_INCREMENT,
    title varchar(255) NOT NULL,
    description varchar(255) NOT NULL,
    status tinyint(1) DEFAULT 0 NOT NULL,
    created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
    PRIMARY KEY (id)
) $charset_collate";
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($sql);
}













