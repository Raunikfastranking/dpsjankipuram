<?php
include "includes/apis.php";
 
?>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include "includes/head.php" ?>
    <title><?= $resultsandacademics_data['data']['title'] ?? "" ?></title>
    <meta name="description" content="<?= $resultsandacademics_data['data']['meta_description'] ?? "" ?>">
    <meta name="keywords" content="<?= $resultsandacademics_data['data']['meta_keywords'] ?? "" ?>">
    <style>
        html, body {
            overflow-x: hidden;
            max-width: 100%;
        }

        .results-academic-content,
        .results-academic-content * {
            box-sizing: border-box !important;
        }

        /* Override hardcoded desktop widths pasted from CMS */
        .results-academic-content div,
        .results-academic-content div[style] {
            max-width: 100% !important;
            box-sizing: border-box !important;
        }

        .results-academic-content div[style*="width: 1280px"],
        .results-academic-content div[style*="width:1280px"],
        .results-academic-content div[style*="width: 1240px"],
        .results-academic-content div[style*="width:1240px"],
        .results-academic-content div[style*="width: 1024px"] {
            width: 100% !important;
            margin-left: 0 !important;
            margin-right: 0 !important;
            padding-left: 0 !important;
            padding-right: 0 !important;
        }

        /* Table Container - smooth horizontal scrolling on mobile */
        .results-academic-content .overflow-x-auto,
        .results-academic-content div.relative.overflow-x-auto,
        .results-table-scroll {
            width: 100% !important;
            max-width: 100% !important;
            overflow-x: auto !important;
            -webkit-overflow-scrolling: touch !important;
            display: block !important;
            margin-top: 1rem;
            margin-bottom: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            border: 1px solid #e5e7eb;
        }

        /* Table & Cells */
        .results-academic-content table {
            width: 100% !important;
            min-width: 580px !important;
            max-width: none !important;
            border-collapse: collapse !important;
            margin: 0 !important;
        }

        .results-academic-content table colgroup {
            display: none !important;
        }

        .results-academic-content table th,
        .results-academic-content table td {
            box-sizing: border-box !important;
            white-space: normal !important;
            word-break: normal !important;
        }

        @media (max-width: 768px) {
            .results-academic-content table {
                min-width: 520px !important;
            }

            .results-academic-content table th,
            .results-academic-content table td {
                padding: 10px 8px !important;
                font-size: 13px !important;
                line-height: 1.4 !important;
            }

            /* Column 1: Sr No */
            .results-academic-content table td:first-child,
            .results-academic-content table th:first-child {
                width: 50px !important;
                min-width: 45px !important;
                max-width: 55px !important;
                text-align: center !important;
            }

            /* Column 2: Documents/Information */
            .results-academic-content table td:nth-child(2),
            .results-academic-content table th:nth-child(2) {
                width: auto !important;
                min-width: 260px !important;
            }

            /* Column 3: Document Link */
            .results-academic-content table td:nth-child(3),
            .results-academic-content table th:nth-child(3) {
                width: 100px !important;
                min-width: 90px !important;
                text-align: center !important;
            }
        }
    </style>
</head>

<body>

    <?php include "includes/header.php" ?>

    <div class="main relative sm:top-[20px] mb-[40px] sm:mb-[120px] ">
        <div class="bg-center flex items-center text-center h-[300px] brud-image"
            >
            <div>
                <h1
                    class="text-[32px] sm:hidden block font-[700] text-white text-left pl-4 mb-5 sm:mb-8 hr-line relative leading-9">
                    <?= strip_tags($resultsandacademics_data['data']['sections'][0]['content_heading']) ?? "" ?>
                </h1>
            </div>

            <div class="md:w-[100%]">
                <h1
                    class="sm:text-[32px] sm:block hidden font-[700] text-white text-left sm:mb-1 hr-line relative leading-9 ml-[7rem]">
                    <?= strip_tags($resultsandacademics_data['data']['sections'][0]['content_heading']) ?? "" ?>
                </h1>
            </div>
        </div>

        <div class="flex m-5" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse flex-wrap">
                <li class="inline-flex items-center">
                    <a href="/" class="inline-flex items-center text-sm font-medium text-blue-main">
                        Home
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="rtl:rotate-180 w-3 h-3 text-blue-main mx-1" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 9 4-4-4-4"></path>
                        </svg>
                        <p class="ms-1 text-sm font-medium text-blue-main">Mandatory Public Disclosure
                        </p>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <svg class="rtl:rotate-180 w-3 h-3 text-blue-main mx-1" aria-hidden="true"
                            xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 6 10">
                            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="m1 9 4-4-4-4"></path>
                        </svg>
                        <a href="results-and-academics" class="ms-1 text-sm font-medium text-blue-main"><?= strip_tags($resultsandacademics_data['data']['sections'][0]['content_heading']) ?? "" ?></a>
                    </div>
                </li>
            </ol>
        </div>

        <?php
        $academic_content = $resultsandacademics_data['data']['sections'][1]['content'] ?? "";
        // Clean up fixed desktop/print widths pasted from CMS rich editor
        $academic_content = preg_replace('/width:\s*12[84]0px;?/i', 'width: 100%; max-width: 100%;', $academic_content);
        $academic_content = preg_replace('/width:\s*\d+pt;?/i', '', $academic_content);
        $academic_content = preg_replace('/\s+width=[\x22\x27]\d+[\x22\x27]/i', '', $academic_content);
        ?>
        <div class="results-academic-content w-full max-w-full overflow-hidden">
            <div class="mt-8 mx-auto 2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] w-full px-3 sm:px-5">
                <?= $academic_content ?>
            </div>
        </div>
           <!-- <div class="sm:mt-10 relative">
                <div>
                    <div class="md:w-[100%]">
                        <div class="relative overflow-x-auto shadow-md sm:rounded-lg my-10">
                            <table class="w-full text-sm text-left rtl:text-right text-gray-500">
                                <thead class="text-xs text-white uppercase bg-[#005224]">
                                    <tr>
                                        <th scope="col" class="px-6 py-4">Sr No</th>
                                        <th scope="col" class="px-6 py-4">Documents/Information</th>
                                        <th scope="col" class="px-6 py-4">Document Link</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="odd:bg-white even:bg-gray-50 border-b">
                                        <th class="px-6 py-2 font-medium text-gray-900 whitespace-nowrap">1</th>
                                        <td class="px-6 py-2 capitalize">Fee Structure For Session 2025-2026</td>
                                        <td class="px-6 py-2">
                                            <a href="http://dpsjnk.superhouseerp.com/Uploads/Site/DPSJNK/DocsAndInfo/Pdf/3df220241121101213126.pdf"
                                                target="_blank"
                                                class="font-medium text-[#005224] hover:underline">View</a>
                                        </td>
                                    </tr>
                                    <tr class="odd:bg-white even:bg-gray-50 border-b">
                                        <th class="px-6 py-2 font-medium text-gray-900 whitespace-nowrap">2</th>
                                        <td class="px-6 py-2 capitalize">Annual Academic Calender</td>
                                        <td class="px-6 py-2">
                                            <a href="http://dpsjnk.superhouseerp.com/Uploads/Site/DPSJNK/DocsAndInfo/Pdf/f3d420247212353581.pdf"
                                                target="_blank"
                                                class="font-medium text-[#005224] hover:underline">View</a>
                                        </td>
                                    </tr>
                                    <tr class="odd:bg-white even:bg-gray-50 border-b">
                                        <th class="px-6 py-2 font-medium text-gray-900 whitespace-nowrap">3</th>
                                        <td class="px-6 py-2 capitalize">List Of School Management Committee (SMC)</td>
                                        <td class="px-6 py-2">
                                            <a href="http://dpsjnk.superhouseerp.com/Uploads/Site/DPSJNK/DocsAndInfo/Pdf/80d0202418124417776.pdf"
                                                target="_blank"
                                                class="font-medium text-[#005224] hover:underline">View</a>
                                        </td>
                                    </tr>
                                    <tr class="odd:bg-white even:bg-gray-50 border-b">
                                        <th class="px-6 py-2 font-medium text-gray-900 whitespace-nowrap">4</th>
                                        <td class="px-6 py-2 capitalize">List Of Parents Teachers Association (PTA)
                                            Members</td>
                                        <td class="px-6 py-2">
                                            <a href="http://dpsjnk.superhouseerp.com/Uploads/Site/DPSJNK/DocsAndInfo/Pdf/0c99202269151513595.pdf"
                                                target="_blank"
                                                class="font-medium text-[#005224] hover:underline">View</a>
                                        </td>
                                    </tr>
                                    <tr class="odd:bg-white even:bg-gray-50 border-b">
                                        <th class="px-6 py-2 font-medium text-gray-900 whitespace-nowrap">5</th>
                                        <td class="px-6 py-2 capitalize"> Result</td>
                                        <td class="px-6 py-2">
                                            <a href="http://dpsjnk.superhouseerp.com/Uploads/Site/DPSJNK/DocsAndInfo/Pdf/6e39202411201213445.pdf"
                                                target="_blank"
                                                class="font-medium text-[#005224] hover:underline">View</a>
                                        </td>
                                    </tr>
                                </tbody>

                            </table>
                        </div>
                    </div>
                </div>
            </div>  -->
        </div>

       
        <!-- <h2 class="text-blue-main font-[700] text-[36px] text-center">Board Examination Results</h2> -->
       
        <div class="mt-8 mx-3 2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto sm:px-5 px-3">
            <!-- <div class="sm:mt-10 relative">
             
                    <div class="md:w-[100%]">
                        <div class="relative overflow-x-auto shadow-md sm:rounded-lg my-10">
                            <h3 class="text-blue-main font-[700] text-[24px] mb-3">Result – Class X</h3>
                            <table class="w-full text-sm text-left rtl:text-right text-gray-500">
                                <thead class="text-xs text-white uppercase bg-[#005224]">
                                    <tr>
                                        <th scope="col" class="px-6 py-4">Sr No</th>
                                        <th scope="col" class="px-6 py-4">Year</th>
                                        <th scope="col" class="px-6 py-4">No. of Registered Students</th>
                                        <th scope="col" class="px-6 py-4">No. of Students Passed</th>
                                        <th scope="col" class="px-6 py-4">Pass Percentage</th>
                                        <th scope="col" class="px-6 py-4">Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="odd:bg-white even:bg-gray-50 border-b">
                                        <th class="px-6 py-2 font-medium text-gray-900 whitespace-nowrap"></th>
                                        <td class="px-6 py-2"></td>
                                        <td class="px-6 py-2"></td>
                                        <td class="px-6 py-2"></td>
                                        <td class="px-6 py-2"></td>
                                        <td class="px-6 py-2"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>  -->
            </div>
        </div>

       
        <div class="mt-8 mx-3 2xl:w-[1280px] lg:w-[1024px] md:w-[767px] sm:w-[640px] sm:mx-auto sm:px-5 px-3">
            <!-- <div class="sm:mt-10 relative">
               
                    <div class="md:w-[100%]">
                        <div class="relative overflow-x-auto shadow-md sm:rounded-lg my-10">
                            <h3 class="text-blue-main font-[700] text-[24px] mb-3">Result – Class XII</h3>
                            <table class="w-full text-sm text-left rtl:text-right text-gray-500">
                                <thead class="text-xs text-white uppercase bg-[#005224]">
                                    <tr>
                                        <th scope="col" class="px-6 py-4">Sr No</th>
                                        <th scope="col" class="px-6 py-4">Year</th>
                                        <th scope="col" class="px-6 py-4">No. of Registered Students</th>
                                        <th scope="col" class="px-6 py-4">No. of Students Passed</th>
                                        <th scope="col" class="px-6 py-4">Pass Percentage</th>
                                        <th scope="col" class="px-6 py-4">Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr class="odd:bg-white even:bg-gray-50 border-b">
                                        <th class="px-6 py-2 font-medium text-gray-900 whitespace-nowrap"></th>
                                        <td class="px-6 py-2"></td>
                                        <td class="px-6 py-2"></td>
                                        <td class="px-6 py-2"></td>
                                        <td class="px-6 py-2"></td>
                                        <td class="px-6 py-2"></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                </div>  -->
            </div>
        </div>

    </div>

    <?php include "includes/footer.php" ?>
    <?php include "includes/foot.php" ?>

</body>

</html>