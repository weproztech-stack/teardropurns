<?php
// app/Views/admin/blogs.php

// Handle Form Submission for Adding/Saving Blog Post
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'save_blog') {
    $title = trim($_POST['title'] ?? '');
    $custom_slug = trim($_POST['slug'] ?? '');
    
    if (!empty($custom_slug)) {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $custom_slug)));
    } else {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title)));
    }

    $author = trim($_POST['author'] ?? 'Admin');
    $meta_title = trim($_POST['meta_title'] ?? '');
    $meta_description = trim($_POST['meta_description'] ?? '');
    $targeted_keywords = trim($_POST['targeted_keywords'] ?? '');
    $content = $_POST['content'] ?? '';

    // Handle Featured Image File Upload
    $featured_image = '';
    if (isset($_FILES['featured_image']) && $_FILES['featured_image']['error'] === UPLOAD_ERR_OK) {
        $fileTmpPath = $_FILES['featured_image']['tmp_name'];
        $fileName = $_FILES['featured_image']['name'];
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        
        $allowedExtensions = ['jpg', 'jpeg', 'png', 'webp'];
        if (in_array($fileExtension, $allowedExtensions)) {
            $newFileName = md5(time() . $fileName) . '.' . $fileExtension;
            $uploadFileDir = $_SERVER['DOCUMENT_ROOT'] . '/uploads/';
            
            if (!is_dir($uploadFileDir)) {
                mkdir($uploadFileDir, 0755, true);
            }
            
            $dest_path = $uploadFileDir . $newFileName;
            if(move_uploaded_file($fileTmpPath, $dest_path)) {
                $featured_image = '/uploads/' . $newFileName;
            }
        }
    }

    if (!empty($title) && !empty($content)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO blogs (title, slug, author, meta_title, meta_description, targeted_keywords, featured_image, content) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$title, $slug, $author, $meta_title, $meta_description, $targeted_keywords, $featured_image, $content]);
            $message = "Blog post published successfully!";
        } catch (\PDOException $e) {
            $message = "Error: " . $e->getMessage();
        }
    }
}

try {
    $stmt = $pdo->query("SELECT * FROM blogs ORDER BY id DESC");
    $blogs = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (\PDOException $e) {
    $blogs = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Blogs - Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
    <!-- TinyMCE CDN -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/tinymce/6.8.2/tinymce.min.js" referrerpolicy="origin"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            tinymce.init({
                selector: '#blogContentEditor',
                height: 350,
                plugins: 'advlist autolink lists link image charmap preview anchor searchreplace visualblocks code fullscreen insertdatetime media table wordcount',
                toolbar: 'undo redo | formatselect | bold italic backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | image link',
                menubar: false,
                branding: false,
                automatic_uploads: true,
                file_picker_types: 'image',
                images_upload_handler: function (blobInfo, progress) {
                    return new Promise((resolve, reject) => {
                        let xhr = new XMLHttpRequest();
                        xhr.open('POST', '/admin/upload-image', true);
                        
                        xhr.upload.onprogress = function (e) {
                            progress(e.loaded / e.total * 100);
                        };
                        
                        xhr.onload = function () {
                            if (xhr.status === 403) {
                                reject({ message: 'HTTP Error: ' + xhr.status, remove: true });
                                return;
                            }
                            if (xhr.status < 200 || xhr.status >= 300) {
                                reject('HTTP Error: ' + xhr.status);
                                return;
                            }
                            
                            try {
                                let json = JSON.parse(xhr.responseText);
                                if (!json || typeof json.location !== 'string') {
                                    reject('Invalid JSON: ' + xhr.responseText);
                                    return;
                                }
                                resolve(json.location);
                            } catch (err) {
                                reject('Parsing error: ' + xhr.responseText);
                            }
                        };
                        
                        xhr.onerror = function () {
                            reject('Image upload failed due to a network error.');
                        };
                        
                        let formData = new FormData();
                        formData.append('file', blobInfo.blob(), blobInfo.filename());
                        xhr.send(formData);
                    });
                }
            });
        });
    </script>
</head>
<body class="bg-slate-50 font-sans antialiased text-slate-800">
    <div class="flex h-screen overflow-hidden">
        
        <!-- Centralized Sidebar Include -->
        <?php include __DIR__ . '/layouts/sidebar.php'; ?>

        <main class="flex-1 overflow-y-auto p-8">
            <header class="flex justify-between items-center mb-8">
                <div>
                    <h2 class="text-2xl font-bold text-slate-900 tracking-tight">Blog Articles CMS</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Publish and manage SEO optimized grief support articles and guides</p>
                </div>
                <button onclick="openBlogModal()" class="bg-blue-600 text-white text-xs font-semibold px-4 py-2.5 rounded-lg hover:bg-blue-700 transition shadow-sm">+ Add New Article</button>
            </header>

            <?php if (!empty($message)): ?>
                <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs rounded-xl font-semibold">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <div class="bg-white rounded-xl shadow-xs border border-slate-200 overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200 text-xs font-semibold text-slate-500 uppercase tracking-wider">
                            <th class="py-3 px-4">Image</th>
                            <th class="py-3 px-4">Title & URL Slug</th>
                            <th class="py-3 px-4">Target Keywords</th>
                            <th class="py-3 px-4">Author</th>
                            <th class="py-3 px-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-sm text-slate-700">
                        <?php if (!empty($blogs)): ?>
                            <?php foreach ($blogs as $b): ?>
                                <tr class="hover:bg-slate-50/60 transition">
                                    <td class="py-3 px-4">
                                        <?php if (!empty($b['featured_image'])): ?>
                                            <img src="<?php echo htmlspecialchars($b['featured_image']); ?>" alt="" class="w-12 h-10 object-cover rounded-lg border border-slate-200">
                                        <?php else: ?>
                                            <div class="w-12 h-10 bg-slate-100 rounded-lg flex items-center justify-center text-xs text-slate-400">No Img</div>
                                        <?php endif; ?>
                                    </td>
                                    <td class="py-3 px-4">
                                        <div class="font-medium text-slate-900"><?php echo htmlspecialchars($b['title']); ?></div>
                                        <div class="text-xs font-mono text-blue-600">/blog/<?php echo htmlspecialchars($b['slug']); ?></div>
                                    </td>
                                    <td class="py-3 px-4 text-xs text-slate-600 font-medium"><?php echo htmlspecialchars($b['targeted_keywords'] ?? 'N/A'); ?></td>
                                    <td class="py-3 px-4 text-slate-600 text-xs"><?php echo htmlspecialchars($b['author']); ?></td>
                                    <td class="py-3 px-4 text-right space-x-2">
                                        <a href="/blog/<?php echo $b['slug']; ?>" target="_blank" class="text-emerald-600 hover:underline text-xs font-semibold">Preview</a>
                                        <a href="#" class="text-blue-600 hover:underline text-xs font-semibold">Edit</a>
                                        <a href="#" class="text-rose-600 hover:underline text-xs font-semibold">Delete</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="py-8 text-center text-slate-400">No blog articles published yet.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <!-- Scrollable Add Blog Article Modal -->
    <div id="blogModal" class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-black/60 backdrop-blur-xs overflow-y-auto">
        <div class="bg-white rounded-2xl max-w-4xl w-full p-6 sm:p-8 shadow-2xl relative my-8 max-h-[90vh] flex flex-col">
            <div class="flex items-center justify-between pb-4 border-b border-slate-200 mb-4 flex-shrink-0">
                <h3 class="font-bold text-xl text-slate-900">Create SEO Optimized Blog Article</h3>
                <button type="button" onclick="closeBlogModal()" class="text-slate-400 hover:text-slate-700 text-2xl font-bold">&times;</button>
            </div>

            <form action="/admin/blogs" method="POST" enctype="multipart/form-data" class="space-y-4 overflow-y-auto pr-2 flex-1">
                <input type="hidden" name="action" value="save_blog">
                
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold text-slate-700 mb-1 uppercase tracking-wider">Article Title</label>
                        <input type="text" name="title" required placeholder="e.g. What Size Urn Do I Need?" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-600">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1 uppercase tracking-wider">Custom URL Slug</label>
                        <input type="text" name="slug" placeholder="e.g. urn-size-guide" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-600">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1 uppercase tracking-wider">Author Name</label>
                        <input type="text" name="author" value="Admin" required class="w-full bg-slate-50 border border-slate-200 rounded-lg px-4 py-2.5 text-sm focus:outline-none focus:border-blue-600">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1 uppercase tracking-wider">Upload Featured Image</label>
                        <input type="file" name="featured_image" accept="image/*" class="w-full bg-slate-50 border border-slate-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-blue-600">
                    </div>
                </div>

                <!-- SEO Section -->
                <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-3">
                    <h4 class="text-xs font-bold text-slate-800 uppercase tracking-wider">SEO Metadata & Keywords</h4>
                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Meta Title (SEO Title)</label>
                            <input type="text" name="meta_title" placeholder="Catchy title for Google search results" class="w-full bg-white border border-slate-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-blue-600">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-600 mb-1">Targeted Keywords</label>
                            <input type="text" name="targeted_keywords" placeholder="urn size calculator, memorial urns" class="w-full bg-white border border-slate-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-blue-600">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-600 mb-1">Meta Description</label>
                        <textarea name="meta_description" rows="2" placeholder="Brief summary under 160 characters for search engine snippet..." class="w-full bg-white border border-slate-200 rounded-lg px-3 py-2 text-xs focus:outline-none focus:border-blue-600"></textarea>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1 uppercase tracking-wider">Article Content & Description (Direct Image Upload Enabled)</label>
                    <textarea id="blogContentEditor" name="content" placeholder="Write your full article with images, headings, and formatting here..."></textarea>
                </div>

                <div class="pt-4 flex justify-end gap-3 border-t border-slate-200 flex-shrink-0">
                    <button type="button" onclick="closeBlogModal()" class="px-5 py-2.5 bg-slate-100 text-slate-700 text-xs font-semibold rounded-lg hover:bg-slate-200">Cancel</button>
                    <button type="submit" class="px-6 py-2.5 bg-blue-600 text-white text-xs font-semibold rounded-lg hover:bg-blue-700 shadow-sm">Publish Article</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openBlogModal() {
            const modal = document.getElementById('blogModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeBlogModal() {
            const modal = document.getElementById('blogModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
</body>
</html>