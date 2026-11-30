<?php
$page = "detail";
include "includes/apis.php";
$blogData22 = $blogData;
$slug = $_GET['slug'] ?? null;
$selectedBlog = null;

// Find blog by slug
if (!empty($slug) && !empty($blogData22['data'])) {
    foreach ($blogData22['data'] as $blog) {
        if ($blog['slug'] === $slug) {
            $selectedBlog = $blog;
            break;
        }
    }
}

$baseHost = (!empty($_SERVER['HTTP_HOST']) ? $_SERVER['HTTP_HOST'] : 'dpsjankipuram.com');
$baseScheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
?>

<html lang="en">

<head>
    <base href="<?= $baseScheme ?>://<?= htmlspecialchars($baseHost) ?>/">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $selectedBlog ? htmlspecialchars($selectedBlog['meta_title']) : 'Blog Detail' ?></title>
    <meta name="description" content="<?= $selectedBlog ? htmlspecialchars($selectedBlog['meta_description']) : 'Blog Detail' ?>">
    <meta name="keywords" content="">
    <?php include "includes/head.php" ?>
    <style>
        /* Editor content — render exactly as saved in CMS */
        .blog-content {
            font-family: inherit;
        }

        .blog-content *,
        .blog-content *::before,
        .blog-content *::after {
            box-sizing: border-box;
        }

        /* Fix: Google Docs/CMS paste sets li { white-space: pre } which pushes
           the bullet text to the next line. Force normal wrapping so the
           bullet stays inline with its text. */
        .blog-content li,
        .blog-content li[style],
        .blog-content li p,
        .blog-content li span {
            white-space: normal !important;
        }

        .blog-content li p {
            display: inline !important;
            margin: 0 !important;
        }

        .blog-content li {
            display: list-item !important;
            margin-bottom: 6px;
        }

        .blog-content ul {
            list-style: disc outside !important;
            padding-inline-start: 40px !important;
            margin: 10px 0 16px !important;
        }

        .blog-content ol {
            list-style: decimal outside !important;
            padding-inline-start: 40px !important;
            margin: 10px 0 16px !important;
        }

        /* Headings inside editor markup — keep editor's inline size but
           restore block display, weight and spacing reset by Tailwind. */
        .blog-content h1,
        .blog-content h2,
        .blog-content h3,
        .blog-content h4,
        .blog-content h5,
        .blog-content h6 {
            display: block !important;
            font-weight: 700 !important;
            color: inherit;
        }

        .blog-content h2 {
            font-size: 22px !important;
            margin: 24px 0 10px !important;
            line-height: 1.3 !important;
        }

        .blog-content h3 {
            font-size: 18px !important;
            margin: 18px 0 8px !important;
            line-height: 1.35 !important;
        }

        .blog-content h4 {
            font-size: 16px !important;
            margin: 14px 0 6px !important;
        }

        /* Links */
        .blog-content a {
            color: #1a56db;
            text-decoration: underline;
        }

        .blog-content a:hover {
            color: #2B3C6B;
        }

        /* Media */
        .blog-content img {
            max-width: 100% !important;
            height: auto !important;
        }

        .blog-content iframe,
        .blog-content video {
            max-width: 100% !important;
        }

        /* Tables */
        .blog-content table {
            width: 100% !important;
            max-width: 100% !important;
            border-collapse: collapse !important;
            display: block;
            overflow-x: auto;
        }

        .blog-content table tbody {
            display: table;
            width: 100%;
        }

        .blog-content table td,
        .blog-content table th {
            padding: 8px 10px;
            border: 1px solid #e5e7eb;
            vertical-align: top;
        }

        /* Blockquote */
        .blog-content blockquote {
            margin: 16px 0;
            padding: 10px 16px;
            border-left: 4px solid #2B3C6B;
            background: #f8f9fb;
            font-style: italic;
        }

        @media (max-width: 640px) {
            .blog-content h2 {
                font-size: 19px !important;
            }

            .blog-content h3 {
                font-size: 16px !important;
            }

            .blog-content {
                font-size: 16px;
            }
        }
    </style>
</head>

<body>

    <?php include "includes/header.php"; ?>

    <div class="main relative sm:top-[20px] sm:mb-[120px] mx-0 sm:mx-2">
        <section class="mt-10 mb-10">
            <div class="xl:w-[1280px] lg:w-[1080px] sm:mx-auto mx-4 px-2">

                <?php if ($selectedBlog): ?>

                    

                    <!-- CATEGORIES -->
                    <div class="text-[#172B4D] text-[15px] tracking-[2px] mb-2">
                        CATEGORY:
                        <?php
                        $total = count($selectedBlog['categories']);
                        foreach ($selectedBlog['categories'] as $i => $cat): ?>
                            <strong><?= htmlspecialchars($cat['name']) ?><?= $i < $total - 1 ? ',' : '' ?></strong>
                        <?php endforeach; ?>
                    </div>

                    <!-- DATE -->
                    <?php
                    $date = $selectedBlog['date'] !== "0002-02-02"
                        ? $selectedBlog['date']
                        : $selectedBlog['created_at'];
                    ?>
                    <div class="text-[#172B4D] text-[15px] mb-1">
                        Published on <strong><?= date("d F Y", strtotime($date)) ?></strong>
                    </div>

                    <!-- TAGS -->
                    <div class="text-[#172B4D] text-[15px] mb-4">
                        Tags:
                        <?php
                        $total = count($selectedBlog['tag']);
                        foreach ($selectedBlog['tag'] as $i => $tag): ?>
                            <strong><?= htmlspecialchars($tag['name']) ?><?= $i < $total - 1 ? ',' : '' ?></strong>
                        <?php endforeach; ?>
                    </div>

                    <!-- MAIN TITLE -->
                    <h1 class="text-[#2B3C6B] text-[40px] font-bold leading-tight mb-4">
                        <?= htmlspecialchars($selectedBlog['main_title']) ?>
                    </h1>

                    <!-- MAIN DESCRIPTION -->
                    <div class="blog-content text-[#70747F] text-[20px] mb-10">
                        <?= $selectedBlog['main_description'] ?>
                    </div>

                    <!-- BLOG SECTIONS -->
                    <?php foreach ($selectedBlog['blogdetails'] as $detail): ?>
                        <div class="mb-12">

                            <img src="<?= $detail['image_url'] ?>"
                                alt="<?= htmlspecialchars(cms_image_alt($detail, 'Blog Section Image')) ?>"
                                class="w-full mb-4 rounded-[10px]" />

                            <h2 class="text-[#2B3C6B] text-[32px] md:leading-10 mt-3 font-semibold">
                                <?= htmlspecialchars($detail['title']) ?>
                            </h2>

                            <div class="blog-content w-full text-[#70747F] text-[20px] mt-2">
                                <?= $detail['description'] ?>
                            </div>

                        </div>
                    <?php endforeach; ?>

                <?php else: ?>
                    <p class="text-red-600 text-lg">No blog found for this slug.</p>
                <?php endif; ?>

            </div>
        </section>
    </div>

    <?php include "includes/footer.php"; ?>
    <?php include "includes/foot.php"; ?>

</body>

</html>