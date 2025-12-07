<?php
// core/centralcrud.php
try {
    require_once __DIR__ . '/db.php';

    header('Content-Type: application/json; charset=utf-8');

    $method = $_SERVER['REQUEST_METHOD'];
    $action = $_POST['action'] ?? null;
    $resource = $_POST['resource'] ?? null;

    // Basic auth check for mutating operations (session-based)
    function require_auth() {
        if (empty($_SESSION['user_id'])) {
            http_response_code(401);
            echo json_encode(['success' => false, 'message' => 'Unauthorized']);
            exit;
        }
    }

    // Helpers
    function json_success($data = [], $msg = '') {
        echo json_encode(['success' => true, 'message' => $msg, 'data' => $data]);
        exit;
    }
    function json_fail($msg = '', $code = 400) {
        http_response_code($code);
        echo json_encode(['success' => false, 'message' => $msg]);
        exit;
    }

    if ($method === 'POST') {
        if (!$action || !$resource) json_fail('Missing action or resource.');

    // ---------- ABOUT ----------
    if ($resource === 'about') {
        if ($action === 'create' || $action === 'update') {
            require_auth();
            $title = $_POST['title'] ?? '';
            $content = $_POST['content'] ?? '';
            $image_path_db = null;

            // Handle file if provided
            if (!empty($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
                $up = $_FILES['image'];
                if ($up['error'] !== UPLOAD_ERR_OK) json_fail('Image upload error.');
                $allowed = ['image/jpeg','image/png','image/webp'];
                if (!in_array($up['type'], $allowed)) json_fail('Invalid image type. Use PNG/JPG/WEBP.');
                if ($up['size'] > 5*1024*1024) json_fail('Image too large (max 5MB).');
                $ext = pathinfo($up['name'], PATHINFO_EXTENSION);
                $fname = bin2hex(random_bytes(8)) . '.' . $ext;
                $targetDir = __DIR__ . '/../uploads/about/';
                if (!is_dir($targetDir)) {
                    if (!mkdir($targetDir, 0755, true)) {
                        json_fail('Failed to create upload directory.');
                    }
                }
                $target = $targetDir . $fname;
                if (!move_uploaded_file($up['tmp_name'], $target)) {
                    json_fail('Failed to move uploaded image. Check directory permissions.');
                }
                $image_path_db = 'uploads/about/' . $fname;
            }

            if ($action === 'create') {
                $stmt = $pdo->prepare("INSERT INTO about (title, content, image_path) VALUES (:title, :content, :image_path)");
                $stmt->execute(['title'=>$title,'content'=>$content,'image_path'=>$image_path_db]);
                json_success(['id' => $pdo->lastInsertId()], 'About created');
            } else {
                $id = intval($_POST['id'] ?? 0);
                if (!$id) json_fail('Missing id for update');
                // If no new image, keep existing path
                if ($image_path_db === null) {
                    $stmt = $pdo->prepare("UPDATE about SET title=:title, content=:content WHERE id=:id");
                    $stmt->execute(['title'=>$title,'content'=>$content,'id'=>$id]);
                } else {
                    // remove old file if exists
                    $old = $pdo->prepare("SELECT image_path FROM about WHERE id=:id");
                    $old->execute(['id'=>$id]);
                    $r = $old->fetch();
                    if ($r && !empty($r['image_path']) && file_exists(__DIR__ . '/../' . $r['image_path'])) {
                        @unlink(__DIR__ . '/../' . $r['image_path']);
                    }
                    $stmt = $pdo->prepare("UPDATE about SET title=:title, content=:content, image_path=:image_path WHERE id=:id");
                    $stmt->execute(['title'=>$title,'content'=>$content,'image_path'=>$image_path_db,'id'=>$id]);
                }
                json_success([], 'About updated');
            }
        } elseif ($action === 'delete') {
            require_auth();
            $id = intval($_POST['id'] ?? 0);
            if (!$id) json_fail('Missing id for delete');
            // delete file
            $stmt = $pdo->prepare("SELECT image_path FROM about WHERE id=:id");
            $stmt->execute(['id'=>$id]);
            $r = $stmt->fetch();
            if ($r && !empty($r['image_path']) && file_exists(__DIR__ . '/../' . $r['image_path'])) {
                @unlink(__DIR__ . '/../' . $r['image_path']);
            }
            $stmt = $pdo->prepare("DELETE FROM about WHERE id=:id");
            $stmt->execute(['id'=>$id]);
            json_success([], 'About deleted');
        } elseif ($action === 'list') {
            $stmt = $pdo->query("SELECT * FROM about ORDER BY id DESC LIMIT 1");
            $rows = $stmt->fetchAll();
            json_success($rows);
        }
    }

    // ---------- SKILLS ----------
    if ($resource === 'skills') {
        if ($action === 'create' || $action === 'update') {
            require_auth();
            $name = $_POST['name'] ?? '';
            $category = $_POST['category'] ?? '';
            $level = $_POST['level'] ?? '';
            $notes = $_POST['notes'] ?? '';
            if ($action === 'create') {
                $stmt = $pdo->prepare("INSERT INTO skills (name, category, level, notes) VALUES (:name, :category, :level, :notes)");
                $stmt->execute(['name'=>$name,'category'=>$category,'level'=>$level,'notes'=>$notes]);
                json_success(['id' => $pdo->lastInsertId()], 'Skill created');
            } else {
                $id = intval($_POST['id'] ?? 0);
                if (!$id) json_fail('Missing id for update');
                $stmt = $pdo->prepare("UPDATE skills SET name=:name, category=:category, level=:level, notes=:notes WHERE id=:id");
                $stmt->execute(['name'=>$name,'category'=>$category,'level'=>$level,'notes'=>$notes,'id'=>$id]);
                json_success([], 'Skill updated');
            }
        } elseif ($action === 'delete') {
            require_auth();
            $id = intval($_POST['id'] ?? 0);
            if (!$id) json_fail('Missing id for delete');
            $stmt = $pdo->prepare("DELETE FROM skills WHERE id=:id");
            $stmt->execute(['id'=>$id]);
            json_success([], 'Skill deleted');
        } elseif ($action === 'list') {
            $stmt = $pdo->query("SELECT * FROM skills ORDER BY id DESC");
            json_success($stmt->fetchAll());
        }
    }

    // ---------- PROJECTS (with image upload) ----------
    if ($resource === 'projects') {
        if ($action === 'create' || $action === 'update') {
            require_auth();
            $title = $_POST['title'] ?? '';
            $description = $_POST['description'] ?? '';
            $tech_stack = $_POST['tech_stack'] ?? '';
            $demo_link = $_POST['demo_link'] ?? '';
            $repo_link = $_POST['repo_link'] ?? '';
            $image_path_db = null;

            // Handle file if provided
            if (!empty($_FILES['image']) && $_FILES['image']['error'] !== UPLOAD_ERR_NO_FILE) {
                $up = $_FILES['image'];
                if ($up['error'] !== UPLOAD_ERR_OK) json_fail('Image upload error.');
                $allowed = ['image/jpeg','image/png','image/webp'];
                if (!in_array($up['type'], $allowed)) json_fail('Invalid image type. Use PNG/JPG/WEBP.');
                if ($up['size'] > 5*1024*1024) json_fail('Image too large (max 5MB).');
                $ext = pathinfo($up['name'], PATHINFO_EXTENSION);
                $fname = bin2hex(random_bytes(8)) . '.' . $ext;
                $targetDir = __DIR__ . '/../uploads/projects/';
                if (!is_dir($targetDir)) {
                    if (!mkdir($targetDir, 0755, true)) {
                        json_fail('Failed to create upload directory.');
                    }
                }
                $target = $targetDir . $fname;
                if (!move_uploaded_file($up['tmp_name'], $target)) {
                    json_fail('Failed to move uploaded image. Check directory permissions.');
                }
                $image_path_db = 'uploads/projects/' . $fname;
            }

            if ($action === 'create') {
                $stmt = $pdo->prepare("INSERT INTO projects (title, description, tech_stack, demo_link, repo_link, image_path) VALUES (:title, :description, :tech_stack, :demo_link, :repo_link, :image_path)");
                $stmt->execute([
                    'title'=>$title,'description'=>$description,'tech_stack'=>$tech_stack,
                    'demo_link'=>$demo_link,'repo_link'=>$repo_link,'image_path'=>$image_path_db
                ]);
                json_success(['id'=>$pdo->lastInsertId()], 'Project created');
            } else {
                $id = intval($_POST['id'] ?? 0);
                if (!$id) json_fail('Missing id for update');
                // If no new image, keep existing path
                if ($image_path_db === null) {
                    $stmt = $pdo->prepare("UPDATE projects SET title=:title, description=:description, tech_stack=:tech_stack, demo_link=:demo_link, repo_link=:repo_link WHERE id=:id");
                    $stmt->execute(['title'=>$title,'description'=>$description,'tech_stack'=>$tech_stack,'demo_link'=>$demo_link,'repo_link'=>$repo_link,'id'=>$id]);
                } else {
                    // remove old file if exists
                    $old = $pdo->prepare("SELECT image_path FROM projects WHERE id=:id");
                    $old->execute(['id'=>$id]);
                    $r = $old->fetch();
                    if ($r && !empty($r['image_path']) && file_exists(__DIR__ . '/../' . $r['image_path'])) {
                        @unlink(__DIR__ . '/../' . $r['image_path']);
                    }
                    $stmt = $pdo->prepare("UPDATE projects SET title=:title, description=:description, tech_stack=:tech_stack, demo_link=:demo_link, repo_link=:repo_link, image_path=:image_path WHERE id=:id");
                    $stmt->execute(['title'=>$title,'description'=>$description,'tech_stack'=>$tech_stack,'demo_link'=>$demo_link,'repo_link'=>$repo_link,'image_path'=>$image_path_db,'id'=>$id]);
                }
                json_success([], 'Project updated');
            }
        } elseif ($action === 'delete') {
            require_auth();
            $id = intval($_POST['id'] ?? 0);
            if (!$id) json_fail('Missing id for delete');
            // delete file
            $stmt = $pdo->prepare("SELECT image_path FROM projects WHERE id=:id");
            $stmt->execute(['id'=>$id]);
            $r = $stmt->fetch();
            if ($r && !empty($r['image_path']) && file_exists(__DIR__ . '/../' . $r['image_path'])) {
                @unlink(__DIR__ . '/../' . $r['image_path']);
            }
            $stmt = $pdo->prepare("DELETE FROM projects WHERE id=:id");
            $stmt->execute(['id'=>$id]);
            json_success([], 'Project deleted');
        } elseif ($action === 'list') {
            $stmt = $pdo->query("SELECT * FROM projects ORDER BY id DESC");
            json_success($stmt->fetchAll());
        }
    }

    // ---------- EDUCATION (with certificate upload) ----------
    if ($resource === 'education') {
        if ($action === 'create' || $action === 'update') {
            require_auth();
            $institution = $_POST['institution'] ?? '';
            $degree = $_POST['degree'] ?? '';
            $field = $_POST['field'] ?? '';
            $start_year = $_POST['start_year'] ?? null;
            $end_year = $_POST['end_year'] ?? null;
            $notes = $_POST['notes'] ?? '';
            $credential_file_db = null;

            if (!empty($_FILES['credential']) && $_FILES['credential']['error'] !== UPLOAD_ERR_NO_FILE) {
                $up = $_FILES['credential'];
                if ($up['error'] !== UPLOAD_ERR_OK) json_fail('Credential upload error.');
                $allowed = ['application/pdf','image/jpeg','image/png'];
                if (!in_array($up['type'], $allowed)) json_fail('Invalid credential file. Use PDF/JPG/PNG.');
                if ($up['size'] > 5*1024*1024) json_fail('Credential too large (max 5MB).');
                $ext = pathinfo($up['name'], PATHINFO_EXTENSION);
                $fname = bin2hex(random_bytes(8)) . '.' . $ext;
                $targetDir = __DIR__ . '/../uploads/certificates/';
                if (!is_dir($targetDir)) {
                    if (!mkdir($targetDir, 0755, true)) {
                        json_fail('Failed to create upload directory.');
                    }
                }
                $target = $targetDir . $fname;
                if (!move_uploaded_file($up['tmp_name'], $target)) {
                    json_fail('Failed to move credential file. Check directory permissions.');
                }
                $credential_file_db = 'uploads/certificates/' . $fname;
            }

            if ($action === 'create') {
                $stmt = $pdo->prepare("INSERT INTO education (institution, degree, field, start_year, end_year, notes, credential_file) VALUES (:institution, :degree, :field, :start_year, :end_year, :notes, :credential_file)");
                $stmt->execute([
                    'institution'=>$institution,'degree'=>$degree,'field'=>$field,
                    'start_year'=>$start_year,'end_year'=>$end_year,'notes'=>$notes,'credential_file'=>$credential_file_db
                ]);
                json_success(['id'=>$pdo->lastInsertId()], 'Education created');
            } else {
                $id = intval($_POST['id'] ?? 0);
                if (!$id) json_fail('Missing id for update');

                if ($credential_file_db === null) {
                    $stmt = $pdo->prepare("UPDATE education SET institution=:institution, degree=:degree, field=:field, start_year=:start_year, end_year=:end_year, notes=:notes WHERE id=:id");
                    $stmt->execute(['institution'=>$institution,'degree'=>$degree,'field'=>$field,'start_year'=>$start_year,'end_year'=>$end_year,'notes'=>$notes,'id'=>$id]);
                } else {
                    // remove old file
                    $old = $pdo->prepare("SELECT credential_file FROM education WHERE id=:id");
                    $old->execute(['id'=>$id]);
                    $r = $old->fetch();
                    if ($r && !empty($r['credential_file']) && file_exists(__DIR__ . '/../' . $r['credential_file'])) {
                        @unlink(__DIR__ . '/../' . $r['credential_file']);
                    }
                    $stmt = $pdo->prepare("UPDATE education SET institution=:institution, degree=:degree, field=:field, start_year=:start_year, end_year=:end_year, notes=:notes, credential_file=:credential_file WHERE id=:id");
                    $stmt->execute(['institution'=>$institution,'degree'=>$degree,'field'=>$field,'start_year'=>$start_year,'end_year'=>$end_year,'notes'=>$notes,'credential_file'=>$credential_file_db,'id'=>$id]);
                }

                json_success([], 'Education updated');
            }
        } elseif ($action === 'delete') {
            require_auth();
            $id = intval($_POST['id'] ?? 0);
            if (!$id) json_fail('Missing id for delete');
            // delete file
            $stmt = $pdo->prepare("SELECT credential_file FROM education WHERE id=:id");
            $stmt->execute(['id'=>$id]);
            $r = $stmt->fetch();
            if ($r && !empty($r['credential_file']) && file_exists(__DIR__ . '/../' . $r['credential_file'])) {
                @unlink(__DIR__ . '/../' . $r['credential_file']);
            }
            $stmt = $pdo->prepare("DELETE FROM education WHERE id=:id");
            $stmt->execute(['id'=>$id]);
            json_success([], 'Education deleted');
        } elseif ($action === 'list') {
            $stmt = $pdo->query("SELECT * FROM education ORDER BY id DESC");
            json_success($stmt->fetchAll());
        }
    }

    // ---------- fallback ----------
    json_fail('Unknown resource or action', 404);
} else {
    json_fail('Invalid request method', 405);
}
} catch (Exception $e) {
    header('Content-Type: application/json; charset=utf-8');
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Server error: ' . $e->getMessage()]);
    exit;
}
