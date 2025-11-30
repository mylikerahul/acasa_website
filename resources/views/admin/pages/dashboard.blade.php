@extends('admin.admin_app')
<script src="https://cdn.ckeditor.com/4.13.0/standard/ckeditor.js">
</script>
@section('content')
    <style type="text/css">
        .box-white {
            border: 1px solid #E4E7EC;
            box-shadow: 0px 4px 8px -2px rgba(16, 24, 40, 0.1), 0px 2px 4px -2px rgba(16, 24, 40, 0.06);
            margin-bottom: 8px;
            background: #FFFFFF;
            padding: 16px;
            border-radius: 8px;
        }
	.btn-trans{background: transparent;}
        .box-white-1 {
            border: 1px solid #D0D5DD;
            background: #FFFFFF;
            padding: 7px 14px;
            ;
            border-radius: 8px;
        }

        .panel-text {
            color: #475467;
            font-weight: 400;
            font-size: 12px;
            line-height: 18px;
            padding-top: 16px;
        }

        .panel-count {
            color: #101828;
            font-weight: 500;
            font-size: 24px;
            line-height: 32px;
        }

        .pt-12 {
            padding-top: 12px;
        }

        .map_container {
            width: 100%;
        }

        .pl-0 {
            padding-left: 0;
            margin-bottom: 20px;
        }

        .pr-8 {
            padding-right: 8px;
        }

        .pl-8 {
            padding-left: 8px;
        }

        .mb-2 {
            margin-bottom: 2px !important;
        }

        .pb-16 {
            padding-bottom: 16px;
        }

        #graff-1 {
            box-shadow: 0px 1px 2px rgba(16, 24, 40, 0.05);
            border: 1px solid #E4E7EC;
            border-radius: 12px;
            background: #FFFFFF;
            padding-top: 12px;
            padding-bottom: 12px;
        }

        #graff-2 {
            box-shadow: 0px 1px 2px rgba(16, 24, 40, 0.05);
            border: 1px solid #E4E7EC;
            border-radius: 12px;
            background: #FFFFFF;
            padding-top: 12px;
            padding-bottom: 12px;
        }

        #graff-3 {
            box-shadow: 0px 1px 2px rgba(16, 24, 40, 0.05);
            border: 1px solid #E4E7EC;
            border-radius: 12px;
            background: #FFFFFF;
            padding-top: 12px;
            padding-bottom: 12px;
        }

        #graff-4 {
            box-shadow: 0px 1px 2px rgba(16, 24, 40, 0.05);
            border: 1px solid #E4E7EC;
            border-radius: 12px;
            background: #FFFFFF;
            padding-top: 12px;
            padding-bottom: 12px;
        }

        .highcharts-title {
            color: #101828 !important;
            fill: #101828 !important;
            font-size: 16px !important;
            font-weight: bold !important;
        }

        .highcharts-root {
            font-family: 'Inter', sans-serif !important;
        }

        .pl-24 {
            padding-left: 24px;
        }

        .pr-24 {
            padding-right: 24px;
        }

        .mt-30 {
            margin-top: 30px;
        }

        .pr-0 {
            padding-right: 0px;
        }

        .pl-0 {
            padding-left: 0px;
        }

        .p-10-14 {
            padding: 10px 14px !important;
        }

        .pt-14 {
            padding-top: 14px;
        }

        .br-12 {
            border-radius: 12px !important;
        }

        .btn-white {
            border: 1px solid #D0D5DD;
            background: #FFFFFF;
            padding: 4px 12px;
            font-weight: 600;
            font-size: 14px;
            line-height: 18px;
            color: #1D2939;
            text-decoration: none;
            border-radius: 8px;
        }

        .box-gray {
            border: 1px solid #E4E7EC;
            padding: 8px;
            background: #FCFCFD;
            border-radius: 4px;
            margin-bottom: 2px;
        }

        .box-gray-1 {
            border: 1px solid #E4E7EC;
            padding: 12px;
            background: #FCFCFD;
            border-radius: 8px;
        }

        .form-input {
            border: 1px solid #D0D5DD;
            background: #FFFFFF;
            padding: 7px 14px;
            width: 99px;
            border-radius: 8px;
            height: 34px;
        }

        .form-label {
            color: #667085;
            font-weight: 400;
            font-size: 12px;
            line-height: 18px;
        }

        .ml-16 {
            margin-left: 16px;
        }

        .mb-8 {
            margin-bottom: 8px;
        }

        .pl-16 {
            padding-left: 16px;
        }

        .pr-16 {
            padding-right: 16px;
        }

        .pb-24 {
            padding-bottom: 24px;
        }

        .c-47 {
            color: #475467;
        }

        .c-10 {
            color: #101828;
        }

        .fs-12 {
            font-size: 12px;
        }

        .fs-13 {
            font-size: 13px;
        }

        .form-check-input {
            border-radius: 4px;
            border: 1px solid #D0D5DD;
        }

        .ab {
            float: right;
            margin-right: 16px;
            margin-bottom: 0px !important;
            margin-top: 15px;
        }

        .ac {
            margin-bottom: 16px
        }

        ;

        .control-label {
            font-size: 12px !important;
            font-weight: 300 !important;
        }

        .Delete {
            float: right;
            font-size: 18px;
            color: #f41d1d;
            margin-top: -14px;
            margin-right: 9px;
        }

        .fbb {
            padding-bottom: 10px;
        }

        .add {
            padding: 2px 11px !important;
            background: white !important;
            border-radius: 8px !important;
        }

        .right {
            float: right;
        }

        .ph {
            width: 100%;
            padding: 9px;
            border-radius: 10px;
        }

        label.col-sm-3.control-label {
            color: #667085;
            font-style: normal;
            font-weight: 400;
            line-height: 18px;
            font-size: 12px;
            padding-left: 7px;
        }

        .input_box .text {
            width: 100%;
            border: 1px solid #D0D5DD;
            border-radius: 8px;
            padding: 6px 10px;
            font-style: normal;
            color: #344054;
            font-weight: 400;
            font-size: 14px;
            line-height: 20px;
        }

        .p7_14 {
            border: 1px solid #D0D5DD;
            border-radius: 4px;
        }
        .btn-check:focus+.btn, .btn:focus{
            box-shadow: none;
        }
    </style>

    <div id="main">
        <!--<div class="page-header">
                <h2>Overview</h2>
            </div>-->

        <div class="container-fluid">
            <div class="row pt-20">
                <a class="col-2 pr-0" style="width: 14.28571428571429%; text-decoration: none;"
                    href="{{ URL::to('admin/properties') }}">
                    <div class="col-12">
                        <div class="box-white">
                            <div class="media">
                                <div class="media-left">
                                    <div class="">
                                        <div class="width-100">
                                            <svg width="36" height="36" viewBox="0 0 36 36" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <rect width="36" height="36" rx="8" fill="#EBE9FE" />
                                                <path d="M26.3334 26.3335H9.66671" stroke="#6938EF" stroke-width="1.5"
                                                    stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                                <path
                                                    d="M15.4917 26.3249L25.4917 26.3416L25.5 13.8916C25.5 13.3332 25.2167 12.8165 24.7583 12.5082L21.425 10.2832C20.8667 9.9082 20.1333 9.9082 19.575 10.2832L16.2417 12.5082C15.775 12.8165 15.5 13.3332 15.5 13.8916L15.4917 26.3249Z"
                                                    stroke="#6938EF" stroke-width="1.5" stroke-miterlimit="10"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                                <path opacity="0.4" d="M11.35 26.3417V23" stroke="#6938EF"
                                                    stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path
                                                    d="M11.3333 18C12.25 18 13 18.75 13 19.6667V21.3333C13 22.25 12.25 23 11.3333 23C10.4167 23 9.66667 22.25 9.66667 21.3333V19.6667C9.66667 18.75 10.4167 18 11.3333 18Z"
                                                    stroke="#6938EF" stroke-width="1.5" stroke-miterlimit="10"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M25.5 19.6665H15.5" stroke="#6938EF" stroke-width="1.5"
                                                    stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                                <path opacity="0.4" d="M20.5 26.3335V23.2085" stroke="#6938EF"
                                                    stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path opacity="0.4"
                                                    d="M20.5 16.75C19.8096 16.75 19.25 16.1904 19.25 15.5C19.25 14.8096 19.8096 14.25 20.5 14.25C21.1904 14.25 21.75 14.8096 21.75 15.5C21.75 16.1904 21.1904 16.75 20.5 16.75Z"
                                                    stroke="#6938EF" stroke-width="1.5" stroke-miterlimit="10"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            <h5 class="margin-none panel-text" id="graphWeek-y">Properties</h5>
                                            <h2 class="margin-none panel-count" id="graphWeek-a">
                                                {{ $properties_count }}
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <!--<div class="media-body">
                                <div class="pull-right width-150">
                                    <i class="fa fa-building fa-4x" style="margin: 8px;"></i>
                                </div>
                            </div>-->
                            </div>
                        </div>
                    </div>
                </a>
                <a class="col-2 pr-0" style="width: 14.28571428571429%; text-decoration: none;"
                    href="{{ URL::to('admin/projects') }}">
                    <div class="col-12">
                        <div class="box-white">
                            <div class="media">
                                <div class="media-left">
                                    <div class="">
                                        <div class="width-100">
                                            <svg width="36" height="36" viewBox="0 0 36 36" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <rect width="36" height="36" rx="8" fill="#FEE4E2" />
                                                <path
                                                    d="M18.8334 26.3332H12.1667C10.5 26.3332 9.66669 25.4998 9.66669 23.8332V17.1665C9.66669 15.4998 10.5 14.6665 12.1667 14.6665H16.3334V23.8332C16.3334 25.4998 17.1667 26.3332 18.8334 26.3332Z"
                                                    stroke="#D92D20" stroke-width="1.5" stroke-miterlimit="10"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                                <path opacity="0.4"
                                                    d="M16.425 11.3335C16.3583 11.5835 16.3334 11.8585 16.3334 12.1668V14.6668H12.1667V13.0002C12.1667 12.0835 12.9167 11.3335 13.8334 11.3335H16.425Z"
                                                    stroke="#D92D20" stroke-width="1.5" stroke-miterlimit="10"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                                <path opacity="0.4" d="M19.6667 14.6665V18.8332" stroke="#D92D20"
                                                    stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path opacity="0.4" d="M23 14.6665V18.8332" stroke="#D92D20"
                                                    stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path
                                                    d="M22.1667 22.1665H20.5C20.0417 22.1665 19.6667 22.5415 19.6667 22.9998V26.3332H23V22.9998C23 22.5415 22.625 22.1665 22.1667 22.1665Z"
                                                    stroke="#D92D20" stroke-width="1.5" stroke-miterlimit="10"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                                <path opacity="0.4" d="M13 18.8335V22.1668" stroke="#D92D20"
                                                    stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path
                                                    d="M16.3333 23.8332V12.1665C16.3333 10.4998 17.1666 9.6665 18.8333 9.6665H23.8333C25.5 9.6665 26.3333 10.4998 26.3333 12.1665V23.8332C26.3333 25.4998 25.5 26.3332 23.8333 26.3332H18.8333C17.1666 26.3332 16.3333 25.4998 16.3333 23.8332Z"
                                                    stroke="#D92D20" stroke-width="1.5" stroke-miterlimit="10"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            <h5 class="margin-none panel-text" id="graphWeek-y">Projects</h5>

                                            <h2 class="margin-none panel-count" id="graphWeek-a">
                                                {{ $projects_count }}
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <!--<div class="media-body">
                                <div class="pull-right width-150">
                                    <i class="fa fa-building-o fa-4x" style="margin: 8px;"></i>
                                </div>
                            </div>-->
                            </div>
                        </div>
                    </div>
                </a>
                <a class="col-2 pr-0" style="width: 14.28571428571429%; text-decoration: none;"
                    href="{{ URL::to('admin/blog') }}">
                    <div class="col-12">
                        <div class="box-white">
                            <div class="media">
                                <div class="media-left">
                                    <div class="">
                                        <div class="width-100">
                                            <svg width="36" height="36" viewBox="0 0 36 36" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <rect width="36" height="36" rx="8" fill="#E0F2FE" />
                                                <path
                                                    d="M21.3334 9.6665H14.6667C11.3334 9.6665 9.66669 11.3332 9.66669 14.6665V25.4998C9.66669 25.9582 10.0417 26.3332 10.5 26.3332H21.3334C24.6667 26.3332 26.3334 24.6665 26.3334 21.3332V14.6665C26.3334 11.3332 24.6667 9.6665 21.3334 9.6665Z"
                                                    stroke="#0BA5EC" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <g opacity="0.4">
                                                    <path
                                                        d="M18.7581 14.5335L14.4331 18.8585C14.2665 19.0251 14.1081 19.3501 14.0748 19.5835L13.8415 21.2335C13.7581 21.8335 14.1748 22.2501 14.7748 22.1668L16.4248 21.9335C16.6581 21.9001 16.9831 21.7418 17.1498 21.5751L21.4748 17.2501C22.2165 16.5085 22.5748 15.6418 21.4748 14.5418C20.3748 13.4335 19.5081 13.7835 18.7581 14.5335Z"
                                                        stroke="#0BA5EC" stroke-width="1.5" stroke-miterlimit="10"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                    <path
                                                        d="M18.1416 15.1499C18.5083 16.4582 19.5333 17.4916 20.8499 17.8582"
                                                        stroke="#0BA5EC" stroke-width="1.5" stroke-miterlimit="10"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                </g>
                                            </svg>
                                            <h5 class="margin-none panel-text" id="graphWeek-y">Blog</h5>

                                            <h2 class="margin-none panel-count" id="graphWeek-a">
                                                {{ $blog }}
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <!--<div class="media-body">
                                <div class="pull-right width-150">
                                    <i class="fa fa-check fa-4x" style="margin: 8px;"></i>
                                </div>
                            </div>-->
                            </div>
                        </div>
                    </div>
                </a>
                <a class="col-2 pr-0" style="width: 14.28571428571429%; text-decoration: none;"
                    href="{{ URL::to('admin/community') }}">
                    <div class="col-12">
                        <div class="box-white">
                            <div class="media">
                                <div class="media-left">
                                    <div class="">
                                        <div class="width-100">
                                            <svg width="36" height="36" viewBox="0 0 36 36" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <rect width="36" height="36" rx="8" fill="#E0F2FE" />
                                                <path opacity="0.4"
                                                    d="M18 19.1917C19.436 19.1917 20.6 18.0276 20.6 16.5917C20.6 15.1558 19.436 13.9917 18 13.9917C16.5641 13.9917 15.4 15.1558 15.4 16.5917C15.4 18.0276 16.5641 19.1917 18 19.1917Z"
                                                    stroke="#1570EF" stroke-width="1.5" />
                                                <path
                                                    d="M11.0167 15.0748C12.6584 7.85817 23.35 7.86651 24.9834 15.0832C25.9417 19.3165 23.3084 22.8998 21 25.1165C19.325 26.7332 16.675 26.7332 14.9917 25.1165C12.6917 22.8998 10.0584 19.3082 11.0167 15.0748Z"
                                                    stroke="#1570EF" stroke-width="1.5" />
                                            </svg>
                                            <h5 class="margin-none panel-text" id="graphWeek-y">Locations</h5>

                                            <h2 class="margin-none panel-count" id="graphWeek-a">
                                                {{ $location }}
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <!--<div class="media-body">
                            <div class="pull-right width-150">
                                <i class="fa fa-map-marker fa-4x" style="margin: 8px;"></i>
                            </div>
                        </div>-->
                            </div>
                        </div>
                    </div>
                </a>

                <a class="col-2 pr-0" style="width: 14.28571428571429%; text-decoration: none;"
                    href="{{ URL::to('admin/contacts') }}">
                    <div class="col-12">
                        <div class="box-white">
                            <div class="media">
                                <div class="media-left">
                                    <div class="">
                                        <div class="width-100">
                                            <svg width="36" height="36" viewBox="0 0 36 36" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <rect width="36" height="36" rx="8" fill="#E0F2FE" />
                                                <path
                                                    d="M21.3334 9.6665H14.6667C11.3334 9.6665 9.66669 11.3332 9.66669 14.6665V25.4998C9.66669 25.9582 10.0417 26.3332 10.5 26.3332H21.3334C24.6667 26.3332 26.3334 24.6665 26.3334 21.3332V14.6665C26.3334 11.3332 24.6667 9.6665 21.3334 9.6665Z"
                                                    stroke="#0BA5EC" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <g opacity="0.4">
                                                    <path
                                                        d="M18.7581 14.5335L14.4331 18.8585C14.2665 19.0251 14.1081 19.3501 14.0748 19.5835L13.8415 21.2335C13.7581 21.8335 14.1748 22.2501 14.7748 22.1668L16.4248 21.9335C16.6581 21.9001 16.9831 21.7418 17.1498 21.5751L21.4748 17.2501C22.2165 16.5085 22.5748 15.6418 21.4748 14.5418C20.3748 13.4335 19.5081 13.7835 18.7581 14.5335Z"
                                                        stroke="#0BA5EC" stroke-width="1.5" stroke-miterlimit="10"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                    <path
                                                        d="M18.1416 15.1499C18.5083 16.4582 19.5333 17.4916 20.8499 17.8582"
                                                        stroke="#0BA5EC" stroke-width="1.5" stroke-miterlimit="10"
                                                        stroke-linecap="round" stroke-linejoin="round" />
                                                </g>
                                            </svg>
                                            <h5 class="margin-none panel-text" id="graphWeek-y">Contact</h5>

                                            <h2 class="margin-none panel-count" id="graphWeek-a">
                                                {{ $contacts }}
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <!--<div class="media-body">
                                <div class="pull-right width-150">
                                    <i class="fa fa-check fa-4x" style="margin: 8px;"></i>
                                </div>
                            </div>-->
                            </div>
                        </div>
                    </div>
                </a>

                <a class="col-2 pr-0" style="width: 14.28571428571429%; text-decoration: none;"
                    href="{{ URL::to('admin/inquiries') }}">
                    <div class="col-12">
                        <div class="box-white">
                            <div class="media">
                                <div class="media-left">
                                    <div class="">
                                        <div class="width-100">
                                            <svg width="36" height="36" viewBox="0 0 36 36" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <rect width="36" height="36" rx="8" fill="#FEF0C7" />
                                                <path
                                                    d="M15.5 26.3332H20.5C24.6666 26.3332 26.3333 24.6665 26.3333 20.4998V15.4998C26.3333 11.3332 24.6666 9.6665 20.5 9.6665H15.5C11.3333 9.6665 9.66663 11.3332 9.66663 15.4998V20.4998C9.66663 24.6665 11.3333 26.3332 15.5 26.3332Z"
                                                    stroke="#DC6803" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path opacity="0.4"
                                                    d="M9.66663 18.8335H12.8C13.4333 18.8335 14.0083 19.1919 14.2916 19.7585L15.0333 21.2502C15.5 22.1669 16.3333 22.1669 16.5333 22.1669H19.475C20.1083 22.1669 20.6833 21.8085 20.9666 21.2419L21.7083 19.7502C21.9916 19.1835 22.5666 18.8252 23.2 18.8252H26.3166"
                                                    stroke="#DC6803" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path opacity="0.4" d="M16.6167 13.8335H19.3917" stroke="#DC6803"
                                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                <path opacity="0.4" d="M15.9166 16.3335H20.0833" stroke="#DC6803"
                                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            <h5 class="margin-none panel-text" id="graphWeek-y">Inquiries</h5>

                                            <h2 class="margin-none panel-count" id="graphWeek-a">
                                                {{ $inquiries }}
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <!--<div class="media-body">
                            <div class="pull-right width-150">
                                <i class="fa fa-send fa-4x" style="margin: 8px;"></i>
                            </div>
                        </div>-->
                            </div>
                        </div>
                    </div>
                </a>
                <a class="col-2 pr-0" style="width: 14.28571428571429%; text-decoration: none;"
                    href="{{ URL::to('admin/users') }}">
                    <div class="col-12">
                        <div class="box-white">
                            <div class="media">
                                <div class="media-left">
                                    <div class="">
                                        <div class="width-100">
                                            <svg width="36" height="36" viewBox="0 0 36 36" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <rect width="36" height="36" rx="8" fill="#E0EAFF" />
                                                <path
                                                    d="M15.6333 17.0582C15.55 17.0498 15.45 17.0498 15.3583 17.0582C13.375 16.9915 11.8 15.3665 11.8 13.3665C11.8 11.3248 13.45 9.6665 15.5 9.6665C17.5417 9.6665 19.2 11.3248 19.2 13.3665C19.1917 15.3665 17.6167 16.9915 15.6333 17.0582Z"
                                                    stroke="#292D32" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path opacity="0.4"
                                                    d="M21.675 11.3335C23.2917 11.3335 24.5917 12.6418 24.5917 14.2502C24.5917 15.8252 23.3417 17.1085 21.7833 17.1668C21.7167 17.1585 21.6417 17.1585 21.5667 17.1668"
                                                    stroke="#292D32" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path
                                                    d="M11.4667 20.1335C9.45 21.4835 9.45 23.6835 11.4667 25.0252C13.7583 26.5585 17.5167 26.5585 19.8083 25.0252C21.825 23.6752 21.825 21.4752 19.8083 20.1335C17.525 18.6085 13.7667 18.6085 11.4667 20.1335Z"
                                                    stroke="#292D32" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path opacity="0.4"
                                                    d="M23.2833 24.6665C23.8833 24.5415 24.45 24.2998 24.9167 23.9415C26.2167 22.9665 26.2167 21.3582 24.9167 20.3832C24.4583 20.0332 23.9 19.7998 23.3083 19.6665"
                                                    stroke="#292D32" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>
                                            <h5 class="margin-none panel-text" id="graphWeek-y">Users</h5>

                                            <h2 class="margin-none panel-count" id="graphWeek-a">
                                                {{ $users }}
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <!--<div class="media-body">
                            <div class="pull-right width-150">
                                <i class="fa fa-users fa-4x" style="margin: 8px;"></i>
                            </div>
                        </div>-->
                            </div>
                        </div>
                    </div>
                </a>
                <a class="col-2 pr-0" style="width: 14.28571428571429%; text-decoration: none;" href="{{ URL::to('admin/agents') }}">
                    <div class="col-12">
                        <div class="box-white">
                            <div class="media">
                                <div class="media-left">
                                    <div class="">
                                        <div class="width-100">
                                            <svg width="36" height="36" viewBox="0 0 36 36" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <rect width="36" height="36" rx="8" fill="#E0EAFF" />
                                                <path
                                                    d="M18 17.9998C20.3012 17.9998 22.1667 16.1344 22.1667 13.8332C22.1667 11.532 20.3012 9.6665 18 9.6665C15.6989 9.6665 13.8334 11.532 13.8334 13.8332C13.8334 16.1344 15.6989 17.9998 18 17.9998Z"
                                                    stroke="#444CE7" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path opacity="0.4"
                                                    d="M25.1583 26.3333C25.1583 23.1083 21.95 20.5 18 20.5C14.05 20.5 10.8417 23.1083 10.8417 26.3333"
                                                    stroke="#444CE7" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>
                                            <h5 class="margin-none panel-text" id="graphWeek-y">Agents</h5>

                                            <h2 class="margin-none panel-count" id="graphWeek-a">
                                                {{$agents}}
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <!--<div class="media-body">
                            <div class="pull-right width-150">
                                <i class="fa fa-users fa-4x" style="margin: 8px;"></i>
                            </div>
                        </div>-->
                            </div>
                        </div>
                    </div>
                </a>
                <a class="col-2 pr-0" style="width: 14.28571428571429%; text-decoration: none;"
                    href="{{ URL::to('admin/subscriber') }}">
                    <div class="col-12">
                        <div class="box-white">
                            <div class="media">
                                <div class="media-left">
                                    <div class="">
                                        <div class="width-100">
                                            <svg width="36" height="36" viewBox="0 0 36 36" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <rect width="36" height="36" rx="8" fill="#D1FADF" />
                                                <path
                                                    d="M15.0833 23.8332H14.6667C11.3333 23.8332 9.66667 22.9998 9.66667 18.8332V14.6665C9.66667 11.3332 11.3333 9.6665 14.6667 9.6665H21.3333C24.6667 9.6665 26.3333 11.3332 26.3333 14.6665V18.8332C26.3333 22.1665 24.6667 23.8332 21.3333 23.8332H20.9167C20.6583 23.8332 20.4083 23.9582 20.25 24.1665L19 25.8332C18.45 26.5665 17.55 26.5665 17 25.8332L15.75 24.1665C15.6167 23.9832 15.3083 23.8332 15.0833 23.8332Z"
                                                    stroke="#039855" stroke-width="1.5" stroke-miterlimit="10"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                                <path opacity="0.4" d="M13.8333 14.6665H22.1667" stroke="#039855"
                                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                <path opacity="0.4" d="M13.8333 18.8335H18.8333" stroke="#039855"
                                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            <h5 class="margin-none panel-text" id="graphWeek-y">Subscribers</h5>

                                            <h2 class="margin-none panel-count" id="graphWeek-a">
                                                {{ $subscriber }}
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <!--<div class="media-body">
                            <div class="pull-right width-150">
                                <i class="fa fa-envelope fa-4x" style="margin: 8px;"></i>
                            </div>
                        </div>-->
                            </div>
                        </div>
                    </div>
                </a>
                <a class="col-2 pr-0" style="width: 14.28571428571429%; text-decoration: none;"
                    href="{{ URL::to('admin/leads') }}">
                    <div class="col-12">
                        <div class="box-white">
                            <div class="media">
                                <div class="media-left">
                                    <div class="">
                                        <div class="width-100">
                                            <svg width="36" height="36" viewBox="0 0 36 36" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <rect width="36" height="36" rx="8" fill="#F2F4F7" />
                                                <path
                                                    d="M26.3333 12.9998V15.0165C26.3333 16.3332 25.5 17.1665 24.1833 17.1665H21.3333V11.3415C21.3333 10.4165 22.0917 9.6665 23.0167 9.6665C23.925 9.67484 24.7583 10.0415 25.3583 10.6415C25.9583 11.2498 26.3333 12.0832 26.3333 12.9998Z"
                                                    stroke="#475467" stroke-width="1.5" stroke-miterlimit="10"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                                <path
                                                    d="M9.66669 13.8332V25.4998C9.66669 26.1915 10.45 26.5832 11 26.1665L12.425 25.0998C12.7584 24.8498 13.225 24.8832 13.525 25.1832L14.9083 26.5748C15.2333 26.8998 15.7667 26.8998 16.0917 26.5748L17.4917 25.1748C17.7834 24.8832 18.25 24.8498 18.575 25.0998L20 26.1665C20.55 26.5748 21.3334 26.1832 21.3334 25.4998V11.3332C21.3334 10.4165 22.0834 9.6665 23 9.6665H13.8334H13C10.5 9.6665 9.66669 11.1582 9.66669 12.9998V13.8332Z"
                                                    stroke="#475467" stroke-width="1.5" stroke-miterlimit="10"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                                <path opacity="0.4" d="M13 15.5H18" stroke="#475467" stroke-width="1.5"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                                <path opacity="0.4" d="M13.625 18.8335H17.375" stroke="#475467"
                                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            <h5 class="margin-none panel-text" id="graphWeek-y">LEADS</h5>

                                            <h2 class="margin-none panel-count" id="graphWeek-a">
                                                {{ $leads }}
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <!--<div class="media-body">
                                <div class="pull-right width-150">
                                    <i class="fa fa-list fa-4x" style="margin: 8px;"></i>
                                </div>
                            </div>-->
                            </div>
                        </div>
                    </div>
                </a>
                <a class="col-2 pr-0" style="width: 14.28571428571429%; text-decoration: none;"
                    href="{{ URL::to('admin/website') }}">
                    <div class="col-12">
                        <div class="box-white">
                            <div class="media">
                                <div class="media-left">
                                    <div class="">
                                        <div class="width-100">
                                            <svg width="36" height="36" viewBox="0 0 36 36" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <rect width="36" height="36" rx="8" fill="#F2F4F7" />
                                                <path opacity="0.4"
                                                    d="M23 19.4V22.4C23 26.4 21.4 28 17.4 28H13.6C9.6 28 8 26.4 8 22.4V18.6C8 14.6 9.6 13 13.6 13H16.6"
                                                    stroke="#292D32" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path d="M23 19.4H19.8C17.4 19.4 16.6 18.6 16.6 16.2V13L23 19.4Z"
                                                    stroke="#292D32" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path opacity="0.4" d="M13 11C13 9.34 14.34 8 16 8H22" stroke="#292D32"
                                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                                <path opacity="0.4"
                                                    d="M27.9999 14V20.19C27.9999 21.74 26.7399 23 25.1899 23"
                                                    stroke="#292D32" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path d="M28 14H25C22.75 14 22 13.25 22 11V8L28 14Z" stroke="#292D32"
                                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            <h5 class="margin-none panel-text" id="graphWeek-y">Pages</h5>

                                            <h2 class="margin-none panel-count" id="graphWeek-a">
                                                {{ $webcontrol }}
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <!--<div class="media-body">
                            <div class="pull-right width-150">
                                <i class="fa fa-globe fa-4x" style="margin: 8px;"></i>
                            </div>
                        </div>-->
                            </div>
                        </div>
                    </div>
                </a>
				<a class="col-2 pr-0" style="width: 14.28571428571429%; text-decoration: none;" href="{{ URL::to('admin/deals') }}">
                    <div class="col-12">
                        <div class="box-white">
                            <div class="media">
                                <div class="media-left">
                                    <div class="">
                                        <div class="width-100">
                                            <svg width="36" height="36" viewBox="0 0 36 36" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <rect width="36" height="36" rx="8" fill="#EBE9FE" />
                                                <path d="M26.3334 26.3335H9.66671" stroke="#6938EF" stroke-width="1.5"
                                                    stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                                <path
                                                    d="M15.4917 26.3249L25.4917 26.3416L25.5 13.8916C25.5 13.3332 25.2167 12.8165 24.7583 12.5082L21.425 10.2832C20.8667 9.9082 20.1333 9.9082 19.575 10.2832L16.2417 12.5082C15.775 12.8165 15.5 13.3332 15.5 13.8916L15.4917 26.3249Z"
                                                    stroke="#6938EF" stroke-width="1.5" stroke-miterlimit="10"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                                <path opacity="0.4" d="M11.35 26.3417V23" stroke="#6938EF"
                                                    stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path
                                                    d="M11.3333 18C12.25 18 13 18.75 13 19.6667V21.3333C13 22.25 12.25 23 11.3333 23C10.4167 23 9.66667 22.25 9.66667 21.3333V19.6667C9.66667 18.75 10.4167 18 11.3333 18Z"
                                                    stroke="#6938EF" stroke-width="1.5" stroke-miterlimit="10"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M25.5 19.6665H15.5" stroke="#6938EF" stroke-width="1.5"
                                                    stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                                <path opacity="0.4" d="M20.5 26.3335V23.2085" stroke="#6938EF"
                                                    stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path opacity="0.4"
                                                    d="M20.5 16.75C19.8096 16.75 19.25 16.1904 19.25 15.5C19.25 14.8096 19.8096 14.25 20.5 14.25C21.1904 14.25 21.75 14.8096 21.75 15.5C21.75 16.1904 21.1904 16.75 20.5 16.75Z"
                                                    stroke="#6938EF" stroke-width="1.5" stroke-miterlimit="10"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                            <h5 class="margin-none panel-text" id="graphWeek-y">Deals</h5>
                                            <h2 class="margin-none panel-count" id="graphWeek-a">
                                                {{$deals}}
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <!--<div class="media-body">
                                <div class="pull-right width-150">
                                    <i class="fa fa-building fa-4x" style="margin: 8px;"></i>
                                </div>
                            </div>-->
                            </div>
                        </div>
                    </div>
                </a>
				<a class="col-2 pr-0" style="width: 14.28571428571429%; text-decoration: none;"
                    href="{{ URL::to('admin/contents/category') }}">
                    <div class="col-12">
                        <div class="box-white">
                            <div class="media">
                                <div class="media-left">
                                    <div class="">
                                        <div class="width-100">
                                            <svg width="36" height="36" viewBox="0 0 36 36" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <rect width="36" height="36" rx="8" fill="#E0EAFF" />
                                                <path
                                                    d="M18 17.9998C20.3012 17.9998 22.1667 16.1344 22.1667 13.8332C22.1667 11.532 20.3012 9.6665 18 9.6665C15.6989 9.6665 13.8334 11.532 13.8334 13.8332C13.8334 16.1344 15.6989 17.9998 18 17.9998Z"
                                                    stroke="#444CE7" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path opacity="0.4"
                                                    d="M25.1583 26.3333C25.1583 23.1083 21.95 20.5 18 20.5C14.05 20.5 10.8417 23.1083 10.8417 26.3333"
                                                    stroke="#444CE7" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>
                                            <h5 class="margin-none panel-text" id="graphWeek-y">Lifestyle</h5>

                                            <h2 class="margin-none panel-count" id="graphWeek-a">
												{{$lifestyles}}
                                            </h2>
                                        </div>
                                    </div>
                                </div>
                                <!--<div class="media-body">
                            <div class="pull-right width-150">
                                <i class="fa fa-users fa-4x" style="margin: 8px;"></i>
                            </div>
                        </div>-->
                            </div>
                        </div>
                    </div>
                </a>
				<a class="col-2 pr-0" style="width: 14.28571428571429%; text-decoration: none;"
                    href="{{ URL::to('admin/jobs') }}">
                    <div class="col-12">
                        <div class="box-white">
                            <div class="media">
                                <div class="media-left">
                                    <div class="">
                                        <div class="width-100">
                                            <svg width="36" height="36" viewBox="0 0 36 36" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <rect width="36" height="36" rx="8" fill="#E0F2FE" />
                                                <path opacity="0.4"
                                                    d="M18 19.1917C19.436 19.1917 20.6 18.0276 20.6 16.5917C20.6 15.1558 19.436 13.9917 18 13.9917C16.5641 13.9917 15.4 15.1558 15.4 16.5917C15.4 18.0276 16.5641 19.1917 18 19.1917Z"
                                                    stroke="#1570EF" stroke-width="1.5" />
                                                <path
                                                    d="M11.0167 15.0748C12.6584 7.85817 23.35 7.86651 24.9834 15.0832C25.9417 19.3165 23.3084 22.8998 21 25.1165C19.325 26.7332 16.675 26.7332 14.9917 25.1165C12.6917 22.8998 10.0584 19.3082 11.0167 15.0748Z"
                                                    stroke="#1570EF" stroke-width="1.5" />
                                            </svg>
                                            <h5 class="margin-none panel-text" id="graphWeek-y">Jobs</h5>

                                            <h2 class="margin-none panel-count" id="graphWeek-a">
											{{$jobs}}
											</h2>
                                        </div>
                                    </div>
                                </div>
                                <!--<div class="media-body">
                            <div class="pull-right width-150">
                                <i class="fa fa-map-marker fa-4x" style="margin: 8px;"></i>
                            </div>
                        </div>-->
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        </div>
        <div class="row pt-12">
            <script src="https://code.highcharts.com/highcharts.js"></script>
            <script src="https://code.highcharts.com/modules/exporting.js"></script>
            <script src="https://code.highcharts.com/modules/export-data.js"></script>
            <script src="https://code.highcharts.com/modules/accessibility.js"></script>
            <div class="col-8 pl-24">
                <!--<div style="margin-bottom: 13px; margin-top: 6px;">
                    <span class="box-white-1" style="font-size: 14px;"><svg width="16" style="margin-right: 8px;"
                            height="18" viewBox="0 0 16 18" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path
                                d="M11 1.5V4.5M5 1.5V4.5M1.25 7.5H14.75M2.75 3H13.25C14.0784 3 14.75 3.67157 14.75 4.5V15C14.75 15.8284 14.0784 16.5 13.25 16.5H2.75C1.92157 16.5 1.25 15.8284 1.25 15V4.5C1.25 3.67157 1.92157 3 2.75 3Z"
                                stroke="#667085" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                        July 18 2022 - August 16 2023
                        <svg width="12" style="margin-left: 10px;" height="6" viewBox="0 0 12 6" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M1.5 0.75L6 5.25L10.5 0.75" stroke="#667085" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                </div>-->
                <div class="box-white br-12 pl-0 pr-0 mb-8">
                    <div class="pl-16 pr-16" style="border-bottom: 1px solid #F2F4F7; margin-bottom: 16px;">
                        <p style="font-size: 16px; font-weight: bold; margin-bottom: 12px;">Task Manager</p>
                    </div>
                    <div class="pl-16 pr-16">
                        <div class="box-gray-1">
                            @foreach ($task as $i => $tasks)
                                <div style="border-bottom: 1px solid #E4E7EC;">
                                    <p class="mb-2 c-10 fs-13" style="font-weight: bold;"><input
                                            style="margin-right: 8px;" class="form-check-input" type="checkbox"
                                            id="name" name="name"> {{$tasks->assign}}
                                        <span style="float: right;">
                                            <span class="c-47 fs-12">Assigned by</span>
                                            <img src="/public/admin_assets/images/img.svg"
                                                style="margin-right: 14px; margin-left: 8px;"> </span>



                                    <div class="btn-group" style="float: right;
                                    margin-top: -26px;
                                    margin-right: -12px;">
                                        <button type="button" class="btn" data-toggle="dropdown"
                                            aria-expanded="false">
                                            <svg width="4" height="15" viewBox="0 0 4 15" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path
                                                    d="M2 8.25C2.41421 8.25 2.75 7.91421 2.75 7.5C2.75 7.08579 2.41421 6.75 2 6.75C1.58579 6.75 1.25 7.08579 1.25 7.5C1.25 7.91421 1.58579 8.25 2 8.25Z"
                                                    stroke="#667085" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path
                                                    d="M2 3C2.41421 3 2.75 2.66421 2.75 2.25C2.75 1.83579 2.41421 1.5 2 1.5C1.58579 1.5 1.25 1.83579 1.25 2.25C1.25 2.66421 1.58579 3 2 3Z"
                                                    stroke="#667085" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                                <path
                                                    d="M2 13.5C2.41421 13.5 2.75 13.1642 2.75 12.75C2.75 12.3358 2.41421 12 2 12C1.58579 12 1.25 12.3358 1.25 12.75C1.25 13.1642 1.58579 13.5 2 13.5Z"
                                                    stroke="#667085" stroke-width="1.5" stroke-linecap="round"
                                                    stroke-linejoin="round" />
                                            </svg>
                                        </button>
                                        <ul class="dropdown-menu dropdown-menu-right" role="menu"
                                            style="left: 3px !important;min-width: 54px;">
                                            <li>
                                                @if (has_permission('user_update'))
                                                    <button data-toggle="modal" class="btn btn-trans w-100" data-id="{{$tasks->id}}" data-target="#edit_task"> <span><i
                                                            class="md md-edit"></i> </span> </button>
                                                @endif
                                            </li>
                                            <li>
                                                @if (has_permission('testimonial_delete'))
                                                    <a
                                                        href="{{ url('admin/dashboard/delete/' .Crypt::encryptString($tasks->id)) }}"><i
                                                            class="md md-delete"></i> </a>
                                                @endif
                                            </li>
                                        </ul>
                                    </div>


                                    </p>
								@if (has_permission('user_update'))
                                    <div class="modal fade" id="edit_task" tabindex="-1" aria-labelledby="edit_task"
                                        aria-hidden="true">
                                        <div class="modal-dialog mw-736">
                                            <div class="modal-content">
                                                <div class="modal-header pt-14 pb-14 pl-16 pr-16">
                                                    <h5 class="modal-title fs-14 lh-24 c-10" id="exampleModalLabel">Task
                                                        Manager</h5>
                                                    <svg data-dismiss="modal" aria-label="Close" width="22"
                                                        height="22" viewBox="0 0 22 22" fill="none"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <path
                                                            d="M14 8L8 14M8 8L14 14M21 11C21 16.5228 16.5228 21 11 21C5.47715 21 1 16.5228 1 11C1 5.47715 5.47715 1 11 1C16.5228 1 21 5.47715 21 11Z"
                                                            stroke="#667085" stroke-width="1.5" stroke-linecap="round"
                                                            stroke-linejoin="round" />
                                                    </svg>
                                                </div>
                                                <div class="modal-body p-20">
                                                    <div class="row pb">
                                                        {!! Form::open(array('role'=>'form', 'enctype' => 'multipart/form-data')) !!} 
                                                        <input type="hidden" name="id"
                                                            value="{{ isset($tasks->id) ? $tasks->id : null }}">

                                                        <div class="input_box">

                                                            <label for="" class="col-sm-3 control-label"
                                                                style="padding-bottom: 4px;">Commission</label>
                                                            <input type="text" name="Commission" id="Commission" value="{{$tasks->Commission}}" class="text required  ac" style="border-radius: 10px;">

                                                        </div>
                                                        <div class="input_box" style="margin-bottom">
                                                            <label for="" class="col-sm-3 control-label"
                                                                style="padding-bottom: 4px;"> Assign </label>
                                                            <select class="form-select ph" name="assign" id="assign">

                                                                <option value="">Assign to User</option>
                                                                @foreach ($User as $_user)
                                                                    <option value="{{ $_user->full_name }}">
                                                                        {{ $_user->full_name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="input_box">
                                                            <label for="" class="col-sm-3 control-label"
                                                                style="padding-bottom: 4px;padding-top: 15px;">
                                                                Date</label>
                                                            <input type="date" name="date" id="date"
                                                                class="text required" style="border-radius: 10px;"
                                                                value="{{ isset($tasks->date) ? $tasks->date : old('date') }}">

                                                        </div>

                                                        <div class="col-md-offset-3 col-sm-9 " style="margin-top: 11px;">
                                                            <button type="submit" class="btn btn-primary" style="background-color: #12B76A !important; border: none !important; margin-right: 16px;margin-right: -6px; float: right;">Save</button>
                
                                                            <button type="button"
                                                                class="btn btn_outline p7_14 fs-14 lh-18 fw-600 c-1d"
                                                                data-dismiss="modal" fdprocessedid="4wpl3z"
                                                                style="margin-right: 10px;    margin-right: 12px;
                                                                float: right;">Cancel</button>

                                                          

                                                        </div>

                                                        {!! Form::close() !!}
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
									@endif
                                    <p class="fs-12 fw-400 c-47 mb-0 pl-24">{{ $tasks->Commission }}</p>
                                    <p class="fs-12 pl-24" style="color: #DC6803;">Due {{ $tasks->date }} <span
                                            style="color: #667085; float: right; font-size: 11px; font-weight: bold;">1d
                                            ago</span></p>
                                </div>
                            @endforeach
                        </div>

                    </div>

                    {!! Form::open(['url' => ['admin/dashboard/addtask'],'class' => 'form-horizontal m-0','name' => 'add_task','id' => 'add_task','role' => 'form','enctype' => 'multipart/form-data',]) !!}

                    <div class="mt-30 pt-14 pl-16 pr-16"
                        style="border-top: 1px solid #E4E7EC;box-shadow: 0px -4px 8px -2px rgba(16, 24, 40, 0.1), 0px -1px 4px -2px rgba(16, 24, 40, 0.06);">
                        <input type="text" id="Commission" name="Commission" class="form-input" style="height: 40px !important; width: 56%;">
                        <input type="date" name="date" id="date" class="box-white-1 p-10-14"style="font-size: 14px;">
						<a href="#" style="color: #1D2939; text-decoration: none;">
						<span class="box-white-1 p-10-14 assign"data-toggle="modal" name="assign" data-target="#add_align"style="font-size: 14px;">
						<svg width="16" style="margin-right: 8px;" height="16"
                                    viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M10.5 9.66683L14.6666 5.50016M14.6666 5.50016L10.5 1.3335M14.6666 5.50016H4.66665C3.78259 5.50016 2.93474 5.85135 2.30962 6.47647C1.6845 7.10159 1.33331 7.94944 1.33331 8.8335V14.6668"
                                        stroke="#475467" stroke-width="1.2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg>
                                Assign</span></a>


                        <div class="modal fade" id="add_align" tabindex="-1" aria-labelledby="add_align"
                            aria-hidden="true">
                            <div class="modal-dialog mw-736">
                                <div class="modal-content">
                                    <div class="modal-header pt-14 pb-14 pl-16 pr-16">
                                        <h5 class="modal-title fs-14 lh-24 c-10" id="exampleModalLabel">Task Manager</h5>
                                        <svg data-dismiss="modal" aria-label="Close" width="22" height="22"
                                            viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path
                                                d="M14 8L8 14M8 8L14 14M21 11C21 16.5228 16.5228 21 11 21C5.47715 21 1 16.5228 1 11C1 5.47715 5.47715 1 11 1C16.5228 1 21 5.47715 21 11Z"
                                                stroke="#667085" stroke-width="1.5" stroke-linecap="round"
                                                stroke-linejoin="round" />
                                        </svg>
                                    </div>
                                    <div class="modal-body p-20">
                                        <div class="row" style="margin-bottom: 15px;">
                                            <div class="input_box" style="margin-bottom">
                                                <label for="" class="col-sm-3 control-label"
                                                    style="padding-bottom: 4px;"> Assign </label>
                                                <select class="form-select ph" name="assign" id="assign">

                                                    <option value="">Assign to User</option>
                                                    @foreach ($User as $_user)
                                                        <option value="{{ $_user->full_name }}">{{ $_user->full_name }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>
                                        <button type="button" class="btn btn_outline p7_14 fs-14 lh-18 fw-600 c-1d"
                                            data-dismiss="modal" fdprocessedid="4wpl3z"
                                            style="margin-right: 10px;">Cancel</button>

                                        <button type="submit" class="btn btn-primary"
                                            style="background-color: #12B76A !important;
                                border: none !important; margin-right: 16px;">Save</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <button type="submit"
                            style="border: none;
                            background: white;
                            padding: 5px;"><span
                                class="box-white-1" style="background: #F2F4F7; padding: 8px 14px;"><svg width="14"
                                    height="14" viewBox="0 0 14 14" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path
                                        d="M1.16669 6.99984H12.8334M12.8334 6.99984L7.00002 1.1665M12.8334 6.99984L7.00002 12.8332"
                                        stroke="#667085" stroke-width="1.2" stroke-linecap="round"
                                        stroke-linejoin="round" />
                                </svg></span> </button>

                    </div>

                    {!! Form::close() !!}

                </div>
                <div class="box-white br-12 pl-0 pr-0 mb-0">
                    <div class="container map_container pl-0 pr-0 mb-0">
                        <div class="pl-16 pr-16" style="border-bottom: 1px solid #F2F4F7; margin-bottom: 16px;">
                            <p style="font-size: 16px; font-weight: bold; margin-bottom: 12px;">Visual Representation</p>
                        </div>
                        <div class="col-sm-6 pr-8 pb-24 pl-16">
                            <figure class="highcharts-figure">
                                <div id="graff-1"></div>
                            </figure>
                        </div>
                        <div class="col-sm-6 pl-8 pb-24 pr-16">
                            <figure class="highcharts-figure">
                                <div id="graff-2"></div>
                            </figure>
                        </div>

                        <div class="col-sm-12 pb-24 pl-16 pr-16">
                            <figure class="highcharts-figure">
                                <div id="graff-3"></div>
                            </figure>
                        </div>
                        <div class="col-sm-12 pl-16 pr-16 mb-0">
                            <figure class="highcharts-figure">
                                <div id="graff-4"></div>
                            </figure>
                        </div>

                        <!--<div class="col-sm-6 pl-0">
                <figure class="highcharts-figure">
                    <div id="graff-5"></div>
                </figure>
                </div>
                <div class="col-sm-6 pl-0">
                <figure class="highcharts-figure">
                    <div id="graff-6"></div>
                </figure>
                </div>-->

                    </div>
                </div>

                <?php
                $tenth = \App\Models\Properties::select(DB::raw('count(id) as `data`'), DB::raw("DATE_FORMAT(complete_date, '%m-%Y') new_date"), DB::raw('YEAR(complete_date) year, MONTH(complete_date) month'))
                    ->groupby('complete_date')
                    ->get();
                //print_r($tenth);
                
                $internationalprojects = \App\Models\Projects::select('id', 'created_at')
                    ->where('country', '250')
                    ->get()
                    ->groupBy(function ($date) {
                        //return Carbon::parse($date->created_at)->format('Y'); // grouping by years
                        return \Carbon\Carbon::parse($date->created_at)->format('m'); // grouping by months
                    });
                
                $projectmcount = [];
                $projectArr = [];
                
                foreach ($internationalprojects as $key => $value) {
                    $projectmcount[(int) $key] = count($value);
                }
                
                for ($i = 1; $i <= 12; $i++) {
                    if (!empty($projectmcount[$i])) {
                        $projectArr[$i] = $projectmcount[$i];
                        //echo $i. " ". $projectArr[$i] ."<br>";
                    } else {
                        $projectArr[$i] = 0;
                        // echo $i. " ". $projectArr[$i] ."<br>";
                    }
                }
                
                $indianprojects = \App\Models\Projects::select('id', 'created_at')
                    ->where('country', '103')
                    ->get()
                    ->groupBy(function ($date) {
                        //return Carbon::parse($date->created_at)->format('Y'); // grouping by years
                        return \Carbon\Carbon::parse($date->created_at)->format('m'); // grouping by months
                    });
                
                $indprojectmcount = [];
                $indprojectArr = [];
                
                foreach ($indianprojects as $key => $value) {
                    $indprojectmcount[(int) $key] = count($value);
                }
                
                for ($i = 1; $i <= 12; $i++) {
                    if (!empty($indprojectmcount[$i])) {
                        $indprojectArr[$i] = $indprojectmcount[$i];
                    } else {
                        $indprojectArr[$i] = 0;
                    }
                }
                ?>
                <script>
                    Highcharts.chart('graff-1', {
                        chart: {
                            type: 'column'
                        },
                        title: {
                            text: 'International Properties from the last 12 month'
                        },
                        subtitle: {
                            text: ''
                        },
                        xAxis: {
                            categories: [
                                'Jan',
                                'Feb',
                                'Mar',
                                'Apr',
                                'May',
                                'Jun',
                                'Jul',
                                'Aug',
                                'Sep',
                                'Oct',
                                'Nov',
                                'Dec'
                            ],
                            crosshair: true
                        },
                        yAxis: {
                            min: 0,
                            title: {
                                text: 'Record per Month (/per)'
                            }
                        },
                        tooltip: {
                            headerFormat: '<span style="font-size:10px">{point.key}</span><table>',
                            pointFormat: '<tr><td style="color:{series.color};padding:0">{series.name}: </td>' +
                                '<td style="padding:0"><b>{point.y:.1f}</b></td></tr>',
                            footerFormat: '</table>',
                            shared: true,
                            useHTML: true
                        },
                        plotOptions: {
                            column: {
                                pointPadding: 0.2,
                                borderWidth: 0
                            }
                        },
                        series: [
                            @foreach (\App\Models\PropertieType::where(['status' => 1])->get() as $type)
                                {
                                    name: "{{ $type->types }}",
                                    <?php
                                    $indianproperties = \App\Models\Properties::select('id', 'created_at')
                                        ->where(['country' => '250', 'property_type' => $type->id])
                                        ->get()
                                        ->groupBy(function ($date) {
                                            //return Carbon::parse($date->created_at)->format('Y'); // grouping by years
                                            return \Carbon\Carbon::parse($date->created_at)->format('m'); // grouping by months
                                        });
                                    
                                    $indpropertymcount = [];
                                    $indpropertyArr = [];
                                    
                                    foreach ($indianproperties as $key => $value) {
                                        $indpropertymcount[(int) $key] = count($value);
                                    }
                                    
                                    for ($i = 1; $i <= 12; $i++) {
                                        if (!empty($indpropertymcount[$i])) {
                                            $indpropertyArr[$i] = $indpropertymcount[$i];
                                        } else {
                                            $indpropertyArr[$i] = 0;
                                        }
                                    }
                                    ?>

                                    data: [{{ $indpropertyArr[1] }}, {{ $indpropertyArr[2] }}, {{ $indpropertyArr[3] }},
                                        {{ $indpropertyArr[4] }}, {{ $indpropertyArr[5] }}, {{ $indpropertyArr[6] }},
                                        {{ $indpropertyArr[7] }}, {{ $indpropertyArr[8] }}, {{ $indpropertyArr[9] }},
                                        {{ $indpropertyArr[10] }}, {{ $indpropertyArr[11] }},
                                        {{ $indpropertyArr[12] }}
                                    ]

                                },
                            @endforeach
                        ]
                    });
                    Highcharts.chart('graff-2', {
                        chart: {
                            type: 'column'
                        },
                        title: {
                            text: 'International Projects from the last 12 month'
                        },
                        subtitle: {
                            text: ''
                        },
                        xAxis: {
                            categories: [
                                'Jan',
                                'Feb',
                                'Mar',
                                'Apr',
                                'May',
                                'Jun',
                                'Jul',
                                'Aug',
                                'Sep',
                                'Oct',
                                'Nov',
                                'Dec'
                            ],
                            crosshair: true
                        },
                        yAxis: {
                            min: 0,
                            title: {
                                text: 'Record per Month (/per)'
                            }
                        },
                        tooltip: {
                            headerFormat: '<span style="font-size:10px">{point.key}</span><table>',
                            pointFormat: '<tr><td style="color:{series.color};padding:0">{series.name}: </td>' +
                                '<td style="padding:0"><b>{point.y:.1f} mm</b></td></tr>',
                            footerFormat: '</table>',
                            shared: true,
                            useHTML: true
                        },
                        plotOptions: {
                            column: {
                                pointPadding: 0.2,
                                borderWidth: 0
                            }
                        },
                        series: [{
                            name: 'Development Projects',
                            data: [{{ $projectArr[1] }}, {{ $projectArr[2] }}, {{ $projectArr[3] }},
                                {{ $projectArr[4] }}, {{ $projectArr[5] }}, {{ $projectArr[6] }},
                                {{ $projectArr[7] }}, {{ $projectArr[8] }}, {{ $projectArr[9] }},
                                {{ $projectArr[10] }}, {{ $projectArr[11] }}, {{ $projectArr[12] }}
                            ]

                        }]
                    });
                    /*Highcharts.chart('graff-3', {
                        chart: {
                            type: 'column'
                        },
                        title: {
                            text: 'Indian Properties from the last 12 month'
                        },
                        subtitle: {
                            text: ''
                        },
                        xAxis: {
                            categories: [
                                'Jan',
                                'Feb',
                                'Mar',
                                'Apr',
                                'May',
                                'Jun',
                                'Jul',
                                'Aug',
                                'Sep',
                                'Oct',
                                'Nov',
                                'Dec'
                            ],
                            crosshair: true
                        },
                        yAxis: {
                            min: 0,
                            title: {
                                text: 'Record per Month (/per)'
                            }
                        },
                        tooltip: {
                            headerFormat: '<span style="font-size:10px">{point.key}</span><table>',
                            pointFormat: '<tr><td style="color:{series.color};padding:0">{series.name}: </td>' +
                                '<td style="padding:0"><b>{point.y:.1f} mm</b></td></tr>',
                            footerFormat: '</table>',
                            shared: true,
                            useHTML: true
                        },
                        plotOptions: {
                            column: {
                                pointPadding: 0.2,
                                borderWidth: 0
                            }
                        },
                        series: [{
                            name: 'Commercail',
                            data: [49.9, 71.5, 106.4, 129.2, 144.0, 176.0, 135.6, 148.5, 216.4, 194.1, 95.6, 54.4]
                    
                        }, {
                            name: 'Development',
                            data: [83.6, 78.8, 98.5, 93.4, 106.0, 84.5, 105.0, 104.3, 91.2, 83.5, 106.6, 92.3]
                    
                        }, {
                            name: 'Rental',
                            data: [48.9, 38.8, 39.3, 41.4, 47.0, 48.3, 59.0, 59.6, 52.4, 65.2, 59.3, 51.2]
                    
                        }, {
                            name: 'Resale',
                            data: [42.4, 33.2, 34.5, 39.7, 52.6, 75.5, 57.4, 60.4, 47.6, 39.1, 46.8, 51.1]
                    
                        }, {
                            name: 'Residentail',
                            data: [42.4, 33.2, 34.5, 39.7, 52.6, 75.5, 57.4, 60.4, 47.6, 39.1, 46.8, 51.1]
                    
                        }]
                    });*/

                    Highcharts.chart('graff-3', {
                        chart: {
                            type: 'column'
                        },
                        title: {
                            text: 'Indian Properties from the last 12 month'
                        },
                        subtitle: {
                            text: ''
                        },
                        xAxis: {
                            categories: [
                                'Jan',
                                'Feb',
                                'Mar',
                                'Apr',
                                'May',
                                'Jun',
                                'Jul',
                                'Aug',
                                'Sep',
                                'Oct',
                                'Nov',
                                'Dec'
                            ],
                            crosshair: true
                        },
                        yAxis: {
                            min: 0,
                            title: {
                                text: 'Record per Month (/per)'
                            }
                        },
                        tooltip: {
                            headerFormat: '<span style="font-size:10px">{point.key}</span><table>',
                            pointFormat: '<tr><td style="color:{series.color};padding:0">{series.name}: </td>' +
                                '<td style="padding:0"><b>{point.y:.1f}</b></td></tr>',
                            footerFormat: '</table>',
                            shared: true,
                            useHTML: true
                        },
                        plotOptions: {
                            column: {
                                pointPadding: 0.2,
                                borderWidth: 0
                            }
                        },
                        series: [
                            @foreach (\App\Models\PropertieType::where(['status' => 1])->get() as $type)
                                {
                                    name: "{{ $type->types }}",
                                    <?php
                                    $indianproperties = \App\Models\Properties::select('id', 'created_at')
                                        ->where(['country' => '103', 'property_type' => $type->id])
                                        ->get()
                                        ->groupBy(function ($date) {
                                            //return Carbon::parse($date->created_at)->format('Y'); // grouping by years
                                            return \Carbon\Carbon::parse($date->created_at)->format('m'); // grouping by months
                                        });
                                    
                                    $indpropertymcount = [];
                                    $indpropertyArr = [];
                                    
                                    foreach ($indianproperties as $key => $value) {
                                        $indpropertymcount[(int) $key] = count($value);
                                    }
                                    
                                    for ($i = 1; $i <= 12; $i++) {
                                        if (!empty($indpropertymcount[$i])) {
                                            $indpropertyArr[$i] = $indpropertymcount[$i];
                                        } else {
                                            $indpropertyArr[$i] = 0;
                                        }
                                    }
                                    ?>

                                    data: [{{ $indpropertyArr[1] }}, {{ $indpropertyArr[2] }}, {{ $indpropertyArr[3] }},
                                        {{ $indpropertyArr[4] }}, {{ $indpropertyArr[5] }}, {{ $indpropertyArr[6] }},
                                        {{ $indpropertyArr[7] }}, {{ $indpropertyArr[8] }}, {{ $indpropertyArr[9] }},
                                        {{ $indpropertyArr[10] }}, {{ $indpropertyArr[11] }},
                                        {{ $indpropertyArr[12] }}
                                    ]

                                },
                            @endforeach
                        ]
                    });

                    Highcharts.chart('graff-4', {
                        chart: {
                            type: 'column'
                        },
                        title: {
                            text: 'International Projects from the last 12 month'
                        },
                        subtitle: {
                            text: ''
                        },
                        xAxis: {
                            categories: [
                                'Jan',
                                'Feb',
                                'Mar',
                                'Apr',
                                'May',
                                'Jun',
                                'Jul',
                                'Aug',
                                'Sep',
                                'Oct',
                                'Nov',
                                'Dec'
                            ],
                            crosshair: true
                        },
                        yAxis: {
                            min: 0,
                            title: {
                                text: 'Record per Month (/per)'
                            }
                        },
                        tooltip: {
                            headerFormat: '<span style="font-size:10px">{point.key}</span><table>',
                            pointFormat: '<tr><td style="color:{series.color};padding:0">{series.name}: </td>' +
                                '<td style="padding:0"><b>{point.y:.1f} mm</b></td></tr>',
                            footerFormat: '</table>',
                            shared: true,
                            useHTML: true
                        },
                        plotOptions: {
                            column: {
                                pointPadding: 0.2,
                                borderWidth: 0
                            }
                        },
                        series: [{
                            name: 'Development Projects',
                            data: [{{ $indprojectArr[1] }}, {{ $indprojectArr[2] }}, {{ $indprojectArr[3] }},
                                {{ $indprojectArr[4] }}, {{ $indprojectArr[5] }}, {{ $indprojectArr[6] }},
                                {{ $indprojectArr[7] }}, {{ $indprojectArr[8] }}, {{ $indprojectArr[9] }},
                                {{ $indprojectArr[10] }}, {{ $indprojectArr[11] }}, {{ $indprojectArr[12] }}
                            ]

                        }]
                    });
                    /*Highcharts.chart('graff-4', {
                        chart: {
                            type: 'column'
                        },
                        title: {
                            text: 'Indian Projects from the last 12 month'
                        },
                        subtitle: {
                            text: ''
                        },
                        xAxis: {
                            categories: [
                                'Jan',
                                'Feb',
                                'Mar',
                                'Apr',
                                'May',
                                'Jun',
                                'Jul',
                                'Aug',
                                'Sep',
                                'Oct',
                                'Nov',
                                'Dec'
                            ],
                            crosshair: true
                        },
                        yAxis: {
                            min: 0,
                            title: {
                                text: 'Record per Month (/per)'
                            }
                        },
                        tooltip: {
                            headerFormat: '<span style="font-size:10px">{point.key}</span><table>',
                            pointFormat: '<tr><td style="color:{series.color};padding:0">{series.name}: </td>' +
                                '<td style="padding:0"><b>{point.y:.1f} mm</b></td></tr>',
                            footerFormat: '</table>',
                            shared: true,
                            useHTML: true
                        },
                        plotOptions: {
                            column: {
                                pointPadding: 0.2,
                                borderWidth: 0
                            }
                        },
                        series: [{
                            name: 'Commercail',
                            data: [49.9, 71.5, 106.4, 129.2, 144.0, 176.0, 135.6, 148.5, 216.4, 194.1, 95.6, 54.4]
                    
                        }, {
                            name: 'Development',
                            data: [83.6, 78.8, 98.5, 93.4, 106.0, 84.5, 105.0, 104.3, 91.2, 83.5, 106.6, 92.3]
                    
                        }, {
                            name: 'Rental',
                            data: [48.9, 38.8, 39.3, 41.4, 47.0, 48.3, 59.0, 59.6, 52.4, 65.2, 59.3, 51.2]
                    
                        }, {
                            name: 'Resale',
                            data: [42.4, 33.2, 34.5, 39.7, 52.6, 75.5, 57.4, 60.4, 47.6, 39.1, 46.8, 51.1]
                    
                        }, {
                            name: 'Residentail',
                            data: [42.4, 33.2, 34.5, 39.7, 52.6, 75.5, 57.4, 60.4, 47.6, 39.1, 46.8, 51.1]
                    
                        }]
                    });*/
                    Highcharts.chart('graff-5', {
                        chart: {
                            type: 'column'
                        },
                        title: {
                            text: 'Other Projects from the last 12 month'
                        },
                        subtitle: {
                            text: ''
                        },
                        xAxis: {
                            categories: [
                                'Jan',
                                'Feb',
                                'Mar',
                                'Apr',
                                'May',
                                'Jun',
                                'Jul',
                                'Aug',
                                'Sep',
                                'Oct',
                                'Nov',
                                'Dec'
                            ],
                            crosshair: true
                        },
                        yAxis: {
                            min: 0,
                            title: {
                                text: 'Record per Month (/per)'
                            }
                        },
                        tooltip: {
                            headerFormat: '<span style="font-size:10px">{point.key}</span><table>',
                            pointFormat: '<tr><td style="color:{series.color};padding:0">{series.name}: </td>' +
                                '<td style="padding:0"><b>{point.y:.1f} mm</b></td></tr>',
                            footerFormat: '</table>',
                            shared: true,
                            useHTML: true
                        },
                        plotOptions: {
                            column: {
                                pointPadding: 0.2,
                                borderWidth: 0
                            }
                        },
                        series: [{
                            name: 'Commercail',
                            data: [49.9, 71.5, 106.4, 129.2, 144.0, 176.0, 135.6, 148.5, 216.4, 194.1, 95.6, 54.4]

                        }, {
                            name: 'Development',
                            data: [83.6, 78.8, 98.5, 93.4, 106.0, 84.5, 105.0, 104.3, 91.2, 83.5, 106.6, 92.3]

                        }, {
                            name: 'Rental',
                            data: [48.9, 38.8, 39.3, 41.4, 47.0, 48.3, 59.0, 59.6, 52.4, 65.2, 59.3, 51.2]

                        }, {
                            name: 'Resale',
                            data: [42.4, 33.2, 34.5, 39.7, 52.6, 75.5, 57.4, 60.4, 47.6, 39.1, 46.8, 51.1]

                        }, {
                            name: 'Residentail',
                            data: [42.4, 33.2, 34.5, 39.7, 52.6, 75.5, 57.4, 60.4, 47.6, 39.1, 46.8, 51.1]

                        }]
                    });
                    Highcharts.chart('graff-6', {
                        chart: {
                            type: 'column'
                        },
                        title: {
                            text: 'Other Properties from the last 12 month'
                        },
                        subtitle: {
                            text: ''
                        },
                        xAxis: {
                            categories: [
                                'Jan',
                                'Feb',
                                'Mar',
                                'Apr',
                                'May',
                                'Jun',
                                'Jul',
                                'Aug',
                                'Sep',
                                'Oct',
                                'Nov',
                                'Dec'
                            ],
                            crosshair: true
                        },
                        yAxis: {
                            min: 0,
                            title: {
                                text: 'Record per Month (/per)'
                            }
                        },
                        tooltip: {
                            headerFormat: '<span style="font-size:10px">{point.key}</span><table>',
                            pointFormat: '<tr><td style="color:{series.color};padding:0">{series.name}: </td>' +
                                '<td style="padding:0"><b>{point.y:.1f} mm</b></td></tr>',
                            footerFormat: '</table>',
                            shared: true,
                            useHTML: true
                        },
                        plotOptions: {
                            column: {
                                pointPadding: 0.2,
                                borderWidth: 0
                            }
                        },
                        series: [{
                            name: 'Commercail',
                            data: [49.9, 71.5, 106.4, 129.2, 144.0, 176.0, 135.6, 148.5, 216.4, 194.1, 95.6, 54.4]

                        }, {
                            name: 'Development',
                            data: [83.6, 78.8, 98.5, 93.4, 106.0, 84.5, 105.0, 104.3, 91.2, 83.5, 106.6, 92.3]

                        }, {
                            name: 'Rental',
                            data: [48.9, 38.8, 39.3, 41.4, 47.0, 48.3, 59.0, 59.6, 52.4, 65.2, 59.3, 51.2]

                        }, {
                            name: 'Resale',
                            data: [42.4, 33.2, 34.5, 39.7, 52.6, 75.5, 57.4, 60.4, 47.6, 39.1, 46.8, 51.1]

                        }, {
                            name: 'Residentail',
                            data: [42.4, 33.2, 34.5, 39.7, 52.6, 75.5, 57.4, 60.4, 47.6, 39.1, 46.8, 51.1]

                        }]
                    });
                </script>

            </div>

            <div class="col-4 pr-24">
                <div class="text-end">
                    {{-- <label for="Target" class="form-label">Commission</label>
                    <input type="text" id="Commission" name="Commission" class="form-input">
                    <label for="Target" class="form-label ml-16">Target</label>
                    <input type="text" id="Target" name="Target" class="form-input"> --}}
                </div>
                <div class="box-white br-12 pl-0 pr-0  mb-8">
                    <div class="pl-16 pr-16" style="border-bottom: 1px solid #F2F4F7; margin-bottom: 16px;">
                        <p style="font-size: 16px; font-weight: bold; margin-bottom: 12px;">Recent Activity</p>
                    </div>
                    <div class="pl-16 pr-16">
                        <svg width="100%" height="52" viewBox="0 0 416 52" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <rect x="0.5" y="18.5" width="15" height="15" rx="7.5"
                                fill="#F9FAFB" />
                            <rect x="0.5" y="18.5" width="15" height="15" rx="7.5"
                                stroke="#D0D5DD" />
                            <rect width="1" height="16" transform="matrix(4.37114e-08 1 1 -4.37114e-08 16 25.5)"
                                fill="#D0D5DD" />
                            <rect x="32.5" y="0.5" width="383" height="51" rx="3.5"
                                fill="#F9FAFB" />
                            <path
                                d="M44.7642 12.5455H45.9091V19.304C45.9091 19.9072 45.7983 20.4196 45.5767 20.8413C45.3551 21.2629 45.0427 21.583 44.6396 21.8015C44.2364 22.02 43.7609 22.1293 43.2131 22.1293C42.696 22.1293 42.2359 22.0354 41.8327 21.8477C41.4296 21.6568 41.1126 21.386 40.8817 21.0352C40.6509 20.6843 40.5355 20.2673 40.5355 19.7841H41.6619C41.6619 20.0518 41.7281 20.2857 41.8604 20.4858C41.9959 20.6828 42.1805 20.8366 42.4144 20.9474C42.6483 21.0582 42.9145 21.1136 43.2131 21.1136C43.5424 21.1136 43.8224 21.0444 44.0533 20.9059C44.2841 20.7674 44.4595 20.5643 44.5795 20.2965C44.7027 20.0257 44.7642 19.6948 44.7642 19.304V12.5455ZM50.1424 22.1662C49.6931 22.1662 49.2853 22.0816 48.919 21.9123C48.5528 21.7399 48.262 21.4922 48.0465 21.169C47.8311 20.8428 47.7234 20.4489 47.7234 19.9872C47.7234 19.581 47.8034 19.2517 47.9634 18.9993C48.1235 18.7438 48.3374 18.5438 48.6051 18.3991C48.8729 18.2545 49.1683 18.1468 49.4915 18.076C49.8177 18.0021 50.1455 17.9437 50.4748 17.9006C50.9057 17.8452 51.255 17.8036 51.5227 17.7759C51.7936 17.7451 51.9905 17.6944 52.1136 17.6236C52.2398 17.5528 52.3029 17.4297 52.3029 17.2543V17.2173C52.3029 16.7618 52.1783 16.4079 51.929 16.1555C51.6828 15.9032 51.3088 15.777 50.8072 15.777C50.2871 15.777 49.8793 15.8909 49.5838 16.1186C49.2884 16.3464 49.0806 16.5895 48.9606 16.848L47.9265 16.4787C48.1112 16.0478 48.3574 15.7124 48.6651 15.4723C48.976 15.2292 49.3145 15.0599 49.6808 14.9645C50.0501 14.866 50.4132 14.8168 50.7702 14.8168C50.998 14.8168 51.2596 14.8445 51.555 14.8999C51.8536 14.9522 52.1413 15.0614 52.4183 15.2276C52.6984 15.3938 52.9308 15.6446 53.1154 15.9801C53.3001 16.3156 53.3924 16.7649 53.3924 17.3281V22H52.3029V21.0398H52.2475C52.1737 21.1937 52.0505 21.3583 51.8782 21.5337C51.7058 21.7092 51.4766 21.8584 51.1903 21.9815C50.9041 22.1046 50.5548 22.1662 50.1424 22.1662ZM50.3086 21.1875C50.7395 21.1875 51.1026 21.1029 51.3981 20.9336C51.6966 20.7643 51.9213 20.5458 52.0721 20.2781C52.226 20.0103 52.3029 19.7287 52.3029 19.4332V18.4361C52.2567 18.4915 52.1552 18.5423 51.9982 18.5884C51.8443 18.6315 51.6658 18.67 51.4627 18.7038C51.2627 18.7346 51.0672 18.7623 50.8764 18.7869C50.6887 18.8085 50.5363 18.8269 50.4194 18.8423C50.1362 18.8793 49.8716 18.9393 49.6254 19.0224C49.3822 19.1024 49.1853 19.224 49.0344 19.3871C48.8867 19.5471 48.8129 19.7656 48.8129 20.0426C48.8129 20.4212 48.9529 20.7074 49.233 20.9013C49.5161 21.0921 49.8746 21.1875 50.3086 21.1875ZM56.4704 17.7344V22H55.3809V14.9091H56.4335V16.017H56.5258C56.692 15.657 56.9444 15.3677 57.2829 15.1491C57.6215 14.9276 58.0585 14.8168 58.594 14.8168C59.0741 14.8168 59.4942 14.9152 59.8543 15.1122C60.2144 15.3061 60.4945 15.6016 60.6945 15.9986C60.8946 16.3925 60.9946 16.8911 60.9946 17.4943V22H59.9051V17.5682C59.9051 17.0111 59.7604 16.5772 59.4711 16.2663C59.1818 15.9524 58.7848 15.7955 58.2801 15.7955C57.9323 15.7955 57.6215 15.8709 57.3476 16.0217C57.0767 16.1725 56.8628 16.3925 56.7059 16.6818C56.5489 16.9711 56.4704 17.322 56.4704 17.7344ZM65.9585 22.1477C65.2752 22.1477 64.6858 21.9969 64.1903 21.6953C63.6979 21.3906 63.3178 20.9659 63.0501 20.4212C62.7854 19.8733 62.6531 19.2363 62.6531 18.5099C62.6531 17.7836 62.7854 17.1435 63.0501 16.5895C63.3178 16.0324 63.6902 15.5985 64.1673 15.2876C64.6474 14.9737 65.2075 14.8168 65.8477 14.8168C66.217 14.8168 66.5817 14.8783 66.9418 15.0014C67.3018 15.1245 67.6296 15.3246 67.9251 15.6016C68.2205 15.8755 68.456 16.2386 68.6314 16.6911C68.8068 17.1435 68.8945 17.7005 68.8945 18.3622V18.8239H63.4286V17.8821H67.7866C67.7866 17.482 67.7066 17.125 67.5465 16.8111C67.3896 16.4972 67.1649 16.2494 66.8725 16.0678C66.5832 15.8862 66.2416 15.7955 65.8477 15.7955C65.4137 15.7955 65.0382 15.9032 64.7212 16.1186C64.4073 16.331 64.1657 16.608 63.9964 16.9496C63.8272 17.2912 63.7425 17.6574 63.7425 18.0483V18.6761C63.7425 19.2116 63.8349 19.6656 64.0195 20.038C64.2073 20.4073 64.4673 20.6889 64.7997 20.8828C65.1321 21.0736 65.5183 21.169 65.9585 21.169C66.2447 21.169 66.5032 21.129 66.734 21.049C66.9679 20.9659 67.1695 20.8428 67.3388 20.6797C67.508 20.5135 67.6388 20.3073 67.7312 20.0611L68.7837 20.3565C68.6729 20.7135 68.4867 21.0275 68.2251 21.2983C67.9635 21.5661 67.6404 21.7753 67.2557 21.9261C66.871 22.0739 66.4386 22.1477 65.9585 22.1477ZM81.9638 15.5H80.8189C80.7512 15.1707 80.6327 14.8814 80.4634 14.6321C80.2972 14.3828 80.0941 14.1735 79.854 14.0043C79.6171 13.8319 79.3539 13.7027 79.0646 13.6165C78.7753 13.5303 78.4737 13.4872 78.1598 13.4872C77.5874 13.4872 77.0688 13.6319 76.604 13.9212C76.1424 14.2105 75.7746 14.6367 75.5007 15.1999C75.2299 15.7631 75.0945 16.4541 75.0945 17.2727C75.0945 18.0914 75.2299 18.7823 75.5007 19.3455C75.7746 19.9087 76.1424 20.335 76.604 20.6243C77.0688 20.9136 77.5874 21.0582 78.1598 21.0582C78.4737 21.0582 78.7753 21.0152 79.0646 20.929C79.3539 20.8428 79.6171 20.7151 79.854 20.5458C80.0941 20.3735 80.2972 20.1626 80.4634 19.9134C80.6327 19.661 80.7512 19.3717 80.8189 19.0455H81.9638C81.8776 19.5286 81.7206 19.9611 81.4929 20.3427C81.2652 20.7243 80.982 21.049 80.6435 21.3168C80.3049 21.5814 79.9248 21.783 79.5032 21.9215C79.0846 22.06 78.6368 22.1293 78.1598 22.1293C77.3535 22.1293 76.6364 21.9323 76.0085 21.5384C75.3807 21.1444 74.8867 20.5843 74.5266 19.858C74.1665 19.1316 73.9865 18.2699 73.9865 17.2727C73.9865 16.2756 74.1665 15.4138 74.5266 14.6875C74.8867 13.9612 75.3807 13.401 76.0085 13.0071C76.6364 12.6132 77.3535 12.4162 78.1598 12.4162C78.6368 12.4162 79.0846 12.4854 79.5032 12.6239C79.9248 12.7624 80.3049 12.9656 80.6435 13.2333C80.982 13.498 81.2652 13.8211 81.4929 14.2028C81.7206 14.5813 81.8776 15.0137 81.9638 15.5ZM86.5468 22.1477C85.9066 22.1477 85.345 21.9954 84.8618 21.6907C84.3817 21.386 84.0062 20.9598 83.7354 20.4119C83.4676 19.8641 83.3337 19.224 83.3337 18.4915C83.3337 17.7528 83.4676 17.1081 83.7354 16.5572C84.0062 16.0063 84.3817 15.5785 84.8618 15.2738C85.345 14.9691 85.9066 14.8168 86.5468 14.8168C87.1869 14.8168 87.7471 14.9691 88.2272 15.2738C88.7104 15.5785 89.0858 16.0063 89.3536 16.5572C89.6244 17.1081 89.7599 17.7528 89.7599 18.4915C89.7599 19.224 89.6244 19.8641 89.3536 20.4119C89.0858 20.9598 88.7104 21.386 88.2272 21.6907C87.7471 21.9954 87.1869 22.1477 86.5468 22.1477ZM86.5468 21.169C87.0331 21.169 87.4331 21.0444 87.7471 20.7951C88.061 20.5458 88.2934 20.218 88.4442 19.8118C88.595 19.4055 88.6704 18.9654 88.6704 18.4915C88.6704 18.0175 88.595 17.5759 88.4442 17.1665C88.2934 16.7572 88.061 16.4264 87.7471 16.174C87.4331 15.9216 87.0331 15.7955 86.5468 15.7955C86.0605 15.7955 85.6604 15.9216 85.3465 16.174C85.0326 16.4264 84.8002 16.7572 84.6494 17.1665C84.4986 17.5759 84.4232 18.0175 84.4232 18.4915C84.4232 18.9654 84.4986 19.4055 84.6494 19.8118C84.8002 20.218 85.0326 20.5458 85.3465 20.7951C85.6604 21.0444 86.0605 21.169 86.5468 21.169ZM94.3036 22.1477C93.6635 22.1477 93.1018 21.9954 92.6186 21.6907C92.1385 21.386 91.763 20.9598 91.4922 20.4119C91.2244 19.8641 91.0906 19.224 91.0906 18.4915C91.0906 17.7528 91.2244 17.1081 91.4922 16.5572C91.763 16.0063 92.1385 15.5785 92.6186 15.2738C93.1018 14.9691 93.6635 14.8168 94.3036 14.8168C94.9438 14.8168 95.5039 14.9691 95.984 15.2738C96.4672 15.5785 96.8427 16.0063 97.1104 16.5572C97.3813 17.1081 97.5167 17.7528 97.5167 18.4915C97.5167 19.224 97.3813 19.8641 97.1104 20.4119C96.8427 20.9598 96.4672 21.386 95.984 21.6907C95.5039 21.9954 94.9438 22.1477 94.3036 22.1477ZM94.3036 21.169C94.7899 21.169 95.19 21.0444 95.5039 20.7951C95.8178 20.5458 96.0502 20.218 96.201 19.8118C96.3518 19.4055 96.4272 18.9654 96.4272 18.4915C96.4272 18.0175 96.3518 17.5759 96.201 17.1665C96.0502 16.7572 95.8178 16.4264 95.5039 16.174C95.19 15.9216 94.7899 15.7955 94.3036 15.7955C93.8174 15.7955 93.4173 15.9216 93.1033 16.174C92.7894 16.4264 92.5571 16.7572 92.4062 17.1665C92.2554 17.5759 92.18 18.0175 92.18 18.4915C92.18 18.9654 92.2554 19.4055 92.4062 19.8118C92.5571 20.218 92.7894 20.5458 93.1033 20.7951C93.4173 21.0444 93.8174 21.169 94.3036 21.169ZM99.1798 24.6591V14.9091H100.232V16.0355H100.362C100.442 15.9124 100.552 15.7554 100.694 15.5646C100.839 15.3707 101.045 15.1984 101.313 15.0476C101.583 14.8937 101.95 14.8168 102.411 14.8168C103.008 14.8168 103.535 14.966 103.99 15.2646C104.446 15.5631 104.801 15.9863 105.057 16.5341C105.312 17.0819 105.44 17.7282 105.44 18.473C105.44 19.224 105.312 19.8749 105.057 20.4258C104.801 20.9736 104.447 21.3983 103.995 21.6999C103.542 21.9985 103.021 22.1477 102.43 22.1477C101.974 22.1477 101.61 22.0723 101.336 21.9215C101.062 21.7676 100.851 21.5937 100.703 21.3999C100.555 21.2029 100.442 21.0398 100.362 20.9105H100.269V24.6591H99.1798ZM100.251 18.4545C100.251 18.9901 100.329 19.4625 100.486 19.8718C100.643 20.2781 100.872 20.5966 101.174 20.8274C101.476 21.0552 101.845 21.169 102.282 21.169C102.738 21.169 103.118 21.049 103.422 20.8089C103.73 20.5658 103.961 20.2396 104.115 19.8303C104.272 19.4179 104.35 18.9593 104.35 18.4545C104.35 17.956 104.273 17.5066 104.119 17.1065C103.969 16.7034 103.739 16.3848 103.432 16.1509C103.127 15.9139 102.744 15.7955 102.282 15.7955C101.839 15.7955 101.466 15.9078 101.165 16.1325C100.863 16.354 100.636 16.6649 100.482 17.065C100.328 17.462 100.251 17.9252 100.251 18.4545ZM110.075 22.1477C109.391 22.1477 108.802 21.9969 108.307 21.6953C107.814 21.3906 107.434 20.9659 107.166 20.4212C106.902 19.8733 106.769 19.2363 106.769 18.5099C106.769 17.7836 106.902 17.1435 107.166 16.5895C107.434 16.0324 107.806 15.5985 108.283 15.2876C108.764 14.9737 109.324 14.8168 109.964 14.8168C110.333 14.8168 110.698 14.8783 111.058 15.0014C111.418 15.1245 111.746 15.3246 112.041 15.6016C112.337 15.8755 112.572 16.2386 112.748 16.6911C112.923 17.1435 113.011 17.7005 113.011 18.3622V18.8239H107.545V17.8821H111.903C111.903 17.482 111.823 17.125 111.663 16.8111C111.506 16.4972 111.281 16.2494 110.989 16.0678C110.699 15.8862 110.358 15.7955 109.964 15.7955C109.53 15.7955 109.154 15.9032 108.837 16.1186C108.524 16.331 108.282 16.608 108.113 16.9496C107.943 17.2912 107.859 17.6574 107.859 18.0483V18.6761C107.859 19.2116 107.951 19.6656 108.136 20.038C108.323 20.4073 108.584 20.6889 108.916 20.8828C109.248 21.0736 109.635 21.169 110.075 21.169C110.361 21.169 110.619 21.129 110.85 21.049C111.084 20.9659 111.286 20.8428 111.455 20.6797C111.624 20.5135 111.755 20.3073 111.847 20.0611L112.9 20.3565C112.789 20.7135 112.603 21.0275 112.341 21.2983C112.08 21.5661 111.757 21.7753 111.372 21.9261C110.987 22.0739 110.555 22.1477 110.075 22.1477ZM114.668 22V14.9091H115.721V15.9801H115.794C115.924 15.6293 116.158 15.3446 116.496 15.1261C116.835 14.9076 117.216 14.7983 117.641 14.7983C117.721 14.7983 117.821 14.7998 117.941 14.8029C118.061 14.806 118.152 14.8106 118.214 14.8168V15.9247C118.177 15.9155 118.092 15.9016 117.96 15.8832C117.83 15.8616 117.693 15.8509 117.549 15.8509C117.204 15.8509 116.896 15.9232 116.625 16.0678C116.358 16.2094 116.145 16.4064 115.988 16.6587C115.834 16.908 115.758 17.1927 115.758 17.5128V22H114.668Z"
                                fill="#0086C9" />
                            <path
                                d="M133.17 12.5455H134.315V18.8054C134.315 19.4517 134.162 20.0288 133.858 20.5366C133.556 21.0413 133.13 21.4399 132.579 21.7322C132.028 22.0215 131.382 22.1662 130.64 22.1662C129.898 22.1662 129.252 22.0215 128.701 21.7322C128.15 21.4399 127.722 21.0413 127.418 20.5366C127.116 20.0288 126.965 19.4517 126.965 18.8054V12.5455H128.11V18.7131C128.11 19.1747 128.212 19.5856 128.415 19.9457C128.618 20.3027 128.907 20.5843 129.283 20.7905C129.661 20.9936 130.114 21.0952 130.64 21.0952C131.166 21.0952 131.619 20.9936 131.997 20.7905C132.376 20.5843 132.665 20.3027 132.865 19.9457C133.068 19.5856 133.17 19.1747 133.17 18.7131V12.5455ZM136.453 24.6591V14.9091H137.506V16.0355H137.635C137.715 15.9124 137.826 15.7554 137.967 15.5646C138.112 15.3707 138.318 15.1984 138.586 15.0476C138.857 14.8937 139.223 14.8168 139.685 14.8168C140.282 14.8168 140.808 14.966 141.264 15.2646C141.719 15.5631 142.075 15.9863 142.33 16.5341C142.585 17.0819 142.713 17.7282 142.713 18.473C142.713 19.224 142.585 19.8749 142.33 20.4258C142.075 20.9736 141.721 21.3983 141.268 21.6999C140.816 21.9985 140.294 22.1477 139.703 22.1477C139.248 22.1477 138.883 22.0723 138.609 21.9215C138.335 21.7676 138.124 21.5937 137.977 21.3999C137.829 21.2029 137.715 21.0398 137.635 20.9105H137.543V24.6591H136.453ZM137.524 18.4545C137.524 18.9901 137.603 19.4625 137.76 19.8718C137.917 20.2781 138.146 20.5966 138.448 20.8274C138.749 21.0552 139.118 21.169 139.555 21.169C140.011 21.169 140.391 21.049 140.696 20.8089C141.004 20.5658 141.234 20.2396 141.388 19.8303C141.545 19.4179 141.624 18.9593 141.624 18.4545C141.624 17.956 141.547 17.5066 141.393 17.1065C141.242 16.7034 141.013 16.3848 140.705 16.1509C140.4 15.9139 140.017 15.7955 139.555 15.7955C139.112 15.7955 138.74 15.9078 138.438 16.1325C138.137 16.354 137.909 16.6649 137.755 17.065C137.601 17.462 137.524 17.9252 137.524 18.4545ZM147.053 22.1477C146.462 22.1477 145.94 21.9985 145.488 21.6999C145.035 21.3983 144.681 20.9736 144.426 20.4258C144.17 19.8749 144.043 19.224 144.043 18.473C144.043 17.7282 144.17 17.0819 144.426 16.5341C144.681 15.9863 145.037 15.5631 145.492 15.2646C145.948 14.966 146.474 14.8168 147.071 14.8168C147.533 14.8168 147.897 14.8937 148.165 15.0476C148.436 15.1984 148.642 15.3707 148.784 15.5646C148.928 15.7554 149.041 15.9124 149.121 16.0355H149.213V12.5455H150.303V22H149.25V20.9105H149.121C149.041 21.0398 148.927 21.2029 148.779 21.3999C148.631 21.5937 148.421 21.7676 148.147 21.9215C147.873 22.0723 147.508 22.1477 147.053 22.1477ZM147.2 21.169C147.637 21.169 148.007 21.0552 148.308 20.8274C148.61 20.5966 148.839 20.2781 148.996 19.8718C149.153 19.4625 149.232 18.9901 149.232 18.4545C149.232 17.9252 149.155 17.462 149.001 17.065C148.847 16.6649 148.619 16.354 148.318 16.1325C148.016 15.9078 147.644 15.7955 147.2 15.7955C146.739 15.7955 146.354 15.9139 146.046 16.1509C145.742 16.3848 145.512 16.7034 145.358 17.1065C145.208 17.5066 145.132 17.956 145.132 18.4545C145.132 18.9593 145.209 19.4179 145.363 19.8303C145.52 20.2396 145.751 20.5658 146.055 20.8089C146.363 21.049 146.745 21.169 147.2 21.169ZM154.536 22.1662C154.087 22.1662 153.679 22.0816 153.313 21.9123C152.946 21.7399 152.656 21.4922 152.44 21.169C152.225 20.8428 152.117 20.4489 152.117 19.9872C152.117 19.581 152.197 19.2517 152.357 18.9993C152.517 18.7438 152.731 18.5438 152.999 18.3991C153.266 18.2545 153.562 18.1468 153.885 18.076C154.211 18.0021 154.539 17.9437 154.868 17.9006C155.299 17.8452 155.649 17.8036 155.916 17.7759C156.187 17.7451 156.384 17.6944 156.507 17.6236C156.633 17.5528 156.696 17.4297 156.696 17.2543V17.2173C156.696 16.7618 156.572 16.4079 156.323 16.1555C156.076 15.9032 155.702 15.777 155.201 15.777C154.681 15.777 154.273 15.8909 153.977 16.1186C153.682 16.3464 153.474 16.5895 153.354 16.848L152.32 16.4787C152.505 16.0478 152.751 15.7124 153.059 15.4723C153.37 15.2292 153.708 15.0599 154.074 14.9645C154.444 14.866 154.807 14.8168 155.164 14.8168C155.392 14.8168 155.653 14.8445 155.949 14.8999C156.247 14.9522 156.535 15.0614 156.812 15.2276C157.092 15.3938 157.324 15.6446 157.509 15.9801C157.694 16.3156 157.786 16.7649 157.786 17.3281V22H156.696V21.0398H156.641C156.567 21.1937 156.444 21.3583 156.272 21.5337C156.099 21.7092 155.87 21.8584 155.584 21.9815C155.298 22.1046 154.948 22.1662 154.536 22.1662ZM154.702 21.1875C155.133 21.1875 155.496 21.1029 155.792 20.9336C156.09 20.7643 156.315 20.5458 156.466 20.2781C156.62 20.0103 156.696 19.7287 156.696 19.4332V18.4361C156.65 18.4915 156.549 18.5423 156.392 18.5884C156.238 18.6315 156.059 18.67 155.856 18.7038C155.656 18.7346 155.461 18.7623 155.27 18.7869C155.082 18.8085 154.93 18.8269 154.813 18.8423C154.53 18.8793 154.265 18.9393 154.019 19.0224C153.776 19.1024 153.579 19.224 153.428 19.3871C153.28 19.5471 153.206 19.7656 153.206 20.0426C153.206 20.4212 153.346 20.7074 153.627 20.9013C153.91 21.0921 154.268 21.1875 154.702 21.1875ZM162.858 14.9091V15.8324H159.184V14.9091H162.858ZM160.255 13.2102H161.344V19.9688C161.344 20.2765 161.389 20.5073 161.478 20.6612C161.57 20.812 161.687 20.9136 161.829 20.9659C161.973 21.0152 162.126 21.0398 162.286 21.0398C162.406 21.0398 162.504 21.0336 162.581 21.0213C162.658 21.0059 162.72 20.9936 162.766 20.9844L162.988 21.9631C162.914 21.9908 162.811 22.0185 162.678 22.0462C162.546 22.0769 162.378 22.0923 162.175 22.0923C161.867 22.0923 161.566 22.0262 161.27 21.8938C160.978 21.7615 160.735 21.5599 160.541 21.2891C160.35 21.0182 160.255 20.6766 160.255 20.2642V13.2102ZM167.394 22.1477C166.711 22.1477 166.121 21.9969 165.626 21.6953C165.133 21.3906 164.753 20.9659 164.486 20.4212C164.221 19.8733 164.089 19.2363 164.089 18.5099C164.089 17.7836 164.221 17.1435 164.486 16.5895C164.753 16.0324 165.126 15.5985 165.603 15.2876C166.083 14.9737 166.643 14.8168 167.283 14.8168C167.653 14.8168 168.017 14.8783 168.377 15.0014C168.737 15.1245 169.065 15.3246 169.361 15.6016C169.656 15.8755 169.892 16.2386 170.067 16.6911C170.242 17.1435 170.33 17.7005 170.33 18.3622V18.8239H164.864V17.8821H169.222C169.222 17.482 169.142 17.125 168.982 16.8111C168.825 16.4972 168.6 16.2494 168.308 16.0678C168.019 15.8862 167.677 15.7955 167.283 15.7955C166.849 15.7955 166.474 15.9032 166.157 16.1186C165.843 16.331 165.601 16.608 165.432 16.9496C165.263 17.2912 165.178 17.6574 165.178 18.0483V18.6761C165.178 19.2116 165.27 19.6656 165.455 20.038C165.643 20.4073 165.903 20.6889 166.235 20.8828C166.568 21.0736 166.954 21.169 167.394 21.169C167.68 21.169 167.939 21.129 168.17 21.049C168.403 20.9659 168.605 20.8428 168.774 20.6797C168.944 20.5135 169.074 20.3073 169.167 20.0611L170.219 20.3565C170.108 20.7135 169.922 21.0275 169.661 21.2983C169.399 21.5661 169.076 21.7753 168.691 21.9261C168.307 22.0739 167.874 22.1477 167.394 22.1477ZM174.665 22.1477C174.074 22.1477 173.552 21.9985 173.1 21.6999C172.648 21.3983 172.294 20.9736 172.038 20.4258C171.783 19.8749 171.655 19.224 171.655 18.473C171.655 17.7282 171.783 17.0819 172.038 16.5341C172.294 15.9863 172.649 15.5631 173.105 15.2646C173.56 14.966 174.086 14.8168 174.683 14.8168C175.145 14.8168 175.51 14.8937 175.778 15.0476C176.048 15.1984 176.255 15.3707 176.396 15.5646C176.541 15.7554 176.653 15.9124 176.733 16.0355H176.825V12.5455H177.915V22H176.862V20.9105H176.733C176.653 21.0398 176.539 21.2029 176.392 21.3999C176.244 21.5937 176.033 21.7676 175.759 21.9215C175.485 22.0723 175.12 22.1477 174.665 22.1477ZM174.813 21.169C175.25 21.169 175.619 21.0552 175.921 20.8274C176.222 20.5966 176.452 20.2781 176.608 19.8718C176.765 19.4625 176.844 18.9901 176.844 18.4545C176.844 17.9252 176.767 17.462 176.613 17.065C176.459 16.6649 176.231 16.354 175.93 16.1325C175.628 15.9078 175.256 15.7955 174.813 15.7955C174.351 15.7955 173.966 15.9139 173.659 16.1509C173.354 16.3848 173.125 16.7034 172.971 17.1065C172.82 17.5066 172.744 17.956 172.744 18.4545C172.744 18.9593 172.821 19.4179 172.975 19.8303C173.132 20.2396 173.363 20.5658 173.668 20.8089C173.976 21.049 174.357 21.169 174.813 21.169ZM186.802 14.9091V15.8324H183.127V14.9091H186.802ZM184.198 13.2102H185.287V19.9688C185.287 20.2765 185.332 20.5073 185.421 20.6612C185.514 20.812 185.631 20.9136 185.772 20.9659C185.917 21.0152 186.069 21.0398 186.229 21.0398C186.349 21.0398 186.448 21.0336 186.525 21.0213C186.602 21.0059 186.663 20.9936 186.709 20.9844L186.931 21.9631C186.857 21.9908 186.754 22.0185 186.622 22.0462C186.489 22.0769 186.322 22.0923 186.118 22.0923C185.811 22.0923 185.509 22.0262 185.214 21.8938C184.921 21.7615 184.678 21.5599 184.484 21.2891C184.293 21.0182 184.198 20.6766 184.198 20.2642V13.2102ZM189.682 17.7344V22H188.593V12.5455H189.682V16.017H189.775C189.941 15.6508 190.19 15.36 190.523 15.1445C190.858 14.926 191.304 14.8168 191.861 14.8168C192.345 14.8168 192.768 14.9137 193.131 15.1076C193.494 15.2984 193.776 15.5923 193.976 15.9893C194.179 16.3833 194.28 16.8849 194.28 17.4943V22H193.191V17.5682C193.191 17.005 193.045 16.5695 192.752 16.2617C192.463 15.9509 192.061 15.7955 191.547 15.7955C191.19 15.7955 190.87 15.8709 190.587 16.0217C190.307 16.1725 190.086 16.3925 189.922 16.6818C189.762 16.9711 189.682 17.322 189.682 17.7344ZM196.274 22V14.9091H197.363V22H196.274ZM196.828 13.7273C196.615 13.7273 196.432 13.6549 196.278 13.5103C196.127 13.3656 196.052 13.1918 196.052 12.9886C196.052 12.7855 196.127 12.6116 196.278 12.467C196.432 12.3223 196.615 12.25 196.828 12.25C197.04 12.25 197.221 12.3223 197.372 12.467C197.526 12.6116 197.603 12.7855 197.603 12.9886C197.603 13.1918 197.526 13.3656 197.372 13.5103C197.221 13.6549 197.04 13.7273 196.828 13.7273ZM204.381 16.4972L203.403 16.7741C203.341 16.611 203.25 16.4525 203.13 16.2987C203.013 16.1417 202.853 16.0124 202.65 15.9109C202.447 15.8093 202.187 15.7585 201.87 15.7585C201.436 15.7585 201.074 15.8585 200.785 16.0586C200.499 16.2556 200.356 16.5064 200.356 16.8111C200.356 17.0819 200.454 17.2958 200.651 17.4528C200.848 17.6097 201.156 17.7405 201.574 17.8452L202.627 18.1037C203.261 18.2576 203.733 18.493 204.044 18.81C204.355 19.1239 204.51 19.5286 204.51 20.0241C204.51 20.4304 204.394 20.7936 204.16 21.1136C203.929 21.4337 203.606 21.6861 203.19 21.8707C202.775 22.0554 202.291 22.1477 201.741 22.1477C201.017 22.1477 200.419 21.9908 199.945 21.6768C199.471 21.3629 199.171 20.9044 199.045 20.3011L200.079 20.0426C200.177 20.4242 200.363 20.7105 200.637 20.9013C200.914 21.0921 201.276 21.1875 201.722 21.1875C202.23 21.1875 202.633 21.0798 202.932 20.8643C203.233 20.6458 203.384 20.3842 203.384 20.0795C203.384 19.8333 203.298 19.6271 203.126 19.4609C202.953 19.2917 202.689 19.1655 202.331 19.0824L201.15 18.8054C200.5 18.6515 200.023 18.413 199.719 18.0898C199.417 17.7636 199.266 17.3558 199.266 16.8665C199.266 16.4664 199.378 16.1125 199.603 15.8047C199.831 15.4969 200.14 15.2553 200.531 15.0799C200.925 14.9045 201.371 14.8168 201.87 14.8168C202.572 14.8168 203.122 14.9706 203.523 15.2784C203.926 15.5862 204.212 15.9924 204.381 16.4972ZM211.099 12.5455V22H209.954V12.5455H211.099ZM214.337 17.7344V22H213.247V14.9091H214.3V16.017H214.392C214.558 15.657 214.811 15.3677 215.149 15.1491C215.488 14.9276 215.925 14.8168 216.46 14.8168C216.94 14.8168 217.36 14.9152 217.721 15.1122C218.081 15.3061 218.361 15.6016 218.561 15.9986C218.761 16.3925 218.861 16.8911 218.861 17.4943V22H217.771V17.5682C217.771 17.0111 217.627 16.5772 217.337 16.2663C217.048 15.9524 216.651 15.7955 216.146 15.7955C215.799 15.7955 215.488 15.8709 215.214 16.0217C214.943 16.1725 214.729 16.3925 214.572 16.6818C214.415 16.9711 214.337 17.322 214.337 17.7344ZM225.69 24.6591V20.9105H225.597C225.517 21.0398 225.403 21.2029 225.256 21.3999C225.108 21.5937 224.897 21.7676 224.623 21.9215C224.349 22.0723 223.985 22.1477 223.529 22.1477C222.938 22.1477 222.417 21.9985 221.964 21.6999C221.512 21.3983 221.158 20.9736 220.902 20.4258C220.647 19.8749 220.519 19.224 220.519 18.473C220.519 17.7282 220.647 17.0819 220.902 16.5341C221.158 15.9863 221.513 15.5631 221.969 15.2646C222.424 14.966 222.951 14.8168 223.548 14.8168C224.009 14.8168 224.374 14.8937 224.642 15.0476C224.913 15.1984 225.119 15.3707 225.26 15.5646C225.405 15.7554 225.517 15.9124 225.597 16.0355H225.727V14.9091H226.779V24.6591H225.69ZM223.677 21.169C224.114 21.169 224.483 21.0552 224.785 20.8274C225.086 20.5966 225.316 20.2781 225.473 19.8718C225.63 19.4625 225.708 18.9901 225.708 18.4545C225.708 17.9252 225.631 17.462 225.477 17.065C225.323 16.6649 225.096 16.354 224.794 16.1325C224.493 15.9078 224.12 15.7955 223.677 15.7955C223.215 15.7955 222.831 15.9139 222.523 16.1509C222.218 16.3848 221.989 16.7034 221.835 17.1065C221.684 17.5066 221.609 17.956 221.609 18.4545C221.609 18.9593 221.686 19.4179 221.84 19.8303C221.997 20.2396 222.227 20.5658 222.532 20.8089C222.84 21.049 223.221 21.169 223.677 21.169ZM233.242 19.1009V14.9091H234.332V22H233.242V20.7997H233.168C233.002 21.1598 232.744 21.466 232.393 21.7184C232.042 21.9677 231.599 22.0923 231.063 22.0923C230.62 22.0923 230.226 21.9954 229.881 21.8015C229.537 21.6045 229.266 21.3091 229.069 20.9151C228.872 20.5181 228.774 20.018 228.774 19.4148V14.9091H229.863V19.3409C229.863 19.858 230.008 20.2704 230.297 20.5781C230.589 20.8859 230.962 21.0398 231.414 21.0398C231.685 21.0398 231.96 20.9705 232.241 20.832C232.524 20.6935 232.761 20.4812 232.951 20.195C233.145 19.9087 233.242 19.544 233.242 19.1009ZM236.327 22V14.9091H237.417V22H236.327ZM236.881 13.7273C236.669 13.7273 236.486 13.6549 236.332 13.5103C236.181 13.3656 236.106 13.1918 236.106 12.9886C236.106 12.7855 236.181 12.6116 236.332 12.467C236.486 12.3223 236.669 12.25 236.881 12.25C237.094 12.25 237.275 12.3223 237.426 12.467C237.58 12.6116 237.657 12.7855 237.657 12.9886C237.657 13.1918 237.58 13.3656 237.426 13.5103C237.275 13.6549 237.094 13.7273 236.881 13.7273ZM239.412 22V14.9091H240.465V15.9801H240.539C240.668 15.6293 240.902 15.3446 241.24 15.1261C241.579 14.9076 241.96 14.7983 242.385 14.7983C242.465 14.7983 242.565 14.7998 242.685 14.8029C242.805 14.806 242.896 14.8106 242.958 14.8168V15.9247C242.921 15.9155 242.836 15.9016 242.704 15.8832C242.574 15.8616 242.438 15.8509 242.293 15.8509C241.948 15.8509 241.64 15.9232 241.37 16.0678C241.102 16.2094 240.889 16.4064 240.733 16.6587C240.579 16.908 240.502 17.1927 240.502 17.5128V22H239.412ZM245.167 24.6591C244.982 24.6591 244.817 24.6437 244.673 24.6129C244.528 24.5852 244.428 24.5575 244.373 24.5298L244.65 23.5696C244.914 23.6373 245.148 23.6619 245.351 23.6435C245.554 23.625 245.734 23.5342 245.891 23.3711C246.051 23.2111 246.198 22.951 246.33 22.5909L246.533 22.0369L243.911 14.9091H245.093L247.05 20.5597H247.124L249.081 14.9091H250.263L247.253 23.0341C247.118 23.4003 246.95 23.7035 246.75 23.9435C246.55 24.1867 246.318 24.3667 246.053 24.4837C245.791 24.6006 245.496 24.6591 245.167 24.6591Z"
                                fill="#1D2939" />
                            <path
                                d="M40.8281 40V39.2969L43.4687 36.4062C43.7786 36.0677 44.0339 35.7734 44.2344 35.5234C44.4349 35.2708 44.5833 35.0339 44.6797 34.8125C44.7786 34.5885 44.8281 34.3542 44.8281 34.1094C44.8281 33.8281 44.7604 33.5846 44.625 33.3789C44.4922 33.1732 44.3099 33.0143 44.0781 32.9023C43.8464 32.7904 43.5859 32.7344 43.2969 32.7344C42.9896 32.7344 42.7214 32.7982 42.4922 32.9258C42.2656 33.0508 42.0898 33.2266 41.9648 33.4531C41.8424 33.6797 41.7813 33.9453 41.7813 34.25H40.8594C40.8594 33.7812 40.9674 33.3698 41.1836 33.0156C41.3997 32.6615 41.694 32.3854 42.0664 32.1875C42.4414 31.9896 42.862 31.8906 43.3281 31.8906C43.7969 31.8906 44.2122 31.9896 44.5742 32.1875C44.9362 32.3854 45.2201 32.6523 45.4258 32.9883C45.6315 33.3242 45.7344 33.6979 45.7344 34.1094C45.7344 34.4036 45.681 34.6914 45.5742 34.9727C45.4701 35.2513 45.2878 35.5625 45.0273 35.9062C44.7695 36.2474 44.4115 36.6641 43.9531 37.1562L42.1563 39.0781V39.1406H45.875V40H40.8281ZM50.1914 40.1094C49.6758 40.1094 49.2161 40.0208 48.8125 39.8437C48.4115 39.6667 48.0924 39.4206 47.8555 39.1055C47.6211 38.7878 47.4935 38.4193 47.4727 38H48.457C48.4779 38.2578 48.5664 38.4805 48.7227 38.668C48.8789 38.8529 49.0833 38.9961 49.3359 39.0977C49.5885 39.1992 49.8685 39.25 50.1758 39.25C50.5195 39.25 50.8242 39.1901 51.0898 39.0703C51.3555 38.9505 51.5638 38.7839 51.7148 38.5703C51.8659 38.3568 51.9414 38.1094 51.9414 37.8281C51.9414 37.5339 51.8685 37.2747 51.7227 37.0508C51.5768 36.8242 51.3633 36.6471 51.082 36.5195C50.8008 36.3919 50.457 36.3281 50.0508 36.3281H49.4102V35.4687H50.0508C50.3685 35.4687 50.6471 35.4115 50.8867 35.2969C51.1289 35.1823 51.3177 35.0208 51.4531 34.8125C51.5911 34.6042 51.6602 34.3594 51.6602 34.0781C51.6602 33.8073 51.6003 33.5716 51.4805 33.3711C51.3607 33.1706 51.1914 33.0143 50.9727 32.9023C50.7565 32.7904 50.5013 32.7344 50.207 32.7344C49.931 32.7344 49.6706 32.7852 49.4258 32.8867C49.1836 32.9857 48.9857 33.1302 48.832 33.3203C48.6784 33.5078 48.5951 33.7344 48.582 34H47.6445C47.6602 33.5807 47.7865 33.2135 48.0234 32.8984C48.2604 32.5807 48.5703 32.3333 48.9531 32.1562C49.3385 31.9792 49.7617 31.8906 50.2227 31.8906C50.7174 31.8906 51.1419 31.9909 51.4961 32.1914C51.8503 32.3893 52.1224 32.651 52.3125 32.9766C52.5026 33.3021 52.5977 33.6536 52.5977 34.0313C52.5977 34.4818 52.4792 34.8659 52.2422 35.1836C52.0078 35.5013 51.6888 35.7214 51.2852 35.8438V35.9062C51.7904 35.9896 52.1849 36.2044 52.4688 36.5508C52.7526 36.8945 52.8945 37.3203 52.8945 37.8281C52.8945 38.263 52.776 38.6536 52.5391 39C52.3047 39.3437 51.9844 39.6146 51.5781 39.8125C51.1719 40.0104 50.7096 40.1094 50.1914 40.1094ZM57.9453 35.5703V36.4297H54.4453V35.5703H57.9453ZM59.1758 40V39.2969L61.8164 36.4062C62.1263 36.0677 62.3815 35.7734 62.582 35.5234C62.7826 35.2708 62.931 35.0339 63.0273 34.8125C63.1263 34.5885 63.1758 34.3542 63.1758 34.1094C63.1758 33.8281 63.1081 33.5846 62.9727 33.3789C62.8398 33.1732 62.6576 33.0143 62.4258 32.9023C62.194 32.7904 61.9336 32.7344 61.6445 32.7344C61.3372 32.7344 61.069 32.7982 60.8398 32.9258C60.6133 33.0508 60.4375 33.2266 60.3125 33.4531C60.1901 33.6797 60.1289 33.9453 60.1289 34.25H59.207C59.207 33.7812 59.3151 33.3698 59.5313 33.0156C59.7474 32.6615 60.0417 32.3854 60.4141 32.1875C60.7891 31.9896 61.2096 31.8906 61.6758 31.8906C62.1445 31.8906 62.5599 31.9896 62.9219 32.1875C63.2839 32.3854 63.5677 32.6523 63.7734 32.9883C63.9792 33.3242 64.082 33.6979 64.082 34.1094C64.082 34.4036 64.0286 34.6914 63.9219 34.9727C63.8177 35.2513 63.6354 35.5625 63.375 35.9062C63.1172 36.2474 62.7591 36.6641 62.3008 37.1562L60.5039 39.0781V39.1406H64.2227V40H59.1758ZM69.2891 35.5703V36.4297H65.7891V35.5703H69.2891ZM70.5195 40V39.2969L73.1602 36.4062C73.4701 36.0677 73.7253 35.7734 73.9258 35.5234C74.1263 35.2708 74.2747 35.0339 74.3711 34.8125C74.4701 34.5885 74.5195 34.3542 74.5195 34.1094C74.5195 33.8281 74.4518 33.5846 74.3164 33.3789C74.1836 33.1732 74.0013 33.0143 73.7695 32.9023C73.5378 32.7904 73.2773 32.7344 72.9883 32.7344C72.681 32.7344 72.4128 32.7982 72.1836 32.9258C71.957 33.0508 71.7813 33.2266 71.6563 33.4531C71.5339 33.6797 71.4727 33.9453 71.4727 34.25H70.5508C70.5508 33.7812 70.6589 33.3698 70.875 33.0156C71.0911 32.6615 71.3854 32.3854 71.7578 32.1875C72.1328 31.9896 72.5534 31.8906 73.0195 31.8906C73.4883 31.8906 73.9036 31.9896 74.2656 32.1875C74.6276 32.3854 74.9115 32.6523 75.1172 32.9883C75.3229 33.3242 75.4258 33.6979 75.4258 34.1094C75.4258 34.4036 75.3724 34.6914 75.2656 34.9727C75.1615 35.2513 74.9792 35.5625 74.7188 35.9062C74.4609 36.2474 74.1029 36.6641 73.6445 37.1562L71.8477 39.0781V39.1406H75.5664V40H70.5195ZM79.7891 40.1094C79.2005 40.1094 78.6992 39.9492 78.2852 39.6289C77.8711 39.306 77.5547 38.8385 77.3359 38.2266C77.1172 37.612 77.0078 36.8698 77.0078 36C77.0078 35.1354 77.1172 34.3971 77.3359 33.7852C77.5573 33.1706 77.875 32.7018 78.2891 32.3789C78.7057 32.0534 79.2057 31.8906 79.7891 31.8906C80.3724 31.8906 80.8711 32.0534 81.2852 32.3789C81.7018 32.7018 82.0195 33.1706 82.2383 33.7852C82.4596 34.3971 82.5703 35.1354 82.5703 36C82.5703 36.8698 82.4609 37.612 82.2422 38.2266C82.0234 38.8385 81.707 39.306 81.293 39.6289C80.8789 39.9492 80.3776 40.1094 79.7891 40.1094ZM79.7891 39.25C80.3724 39.25 80.8255 38.9687 81.1484 38.4062C81.4714 37.8437 81.6328 37.0417 81.6328 36C81.6328 35.3073 81.5586 34.7174 81.4102 34.2305C81.2643 33.7435 81.0534 33.3724 80.7773 33.1172C80.5039 32.862 80.1745 32.7344 79.7891 32.7344C79.2109 32.7344 78.7591 33.0195 78.4336 33.5898C78.1081 34.1576 77.9453 34.9609 77.9453 36C77.9453 36.6927 78.0182 37.2812 78.1641 37.7656C78.3099 38.25 78.5195 38.6185 78.793 38.8711C79.069 39.1237 79.401 39.25 79.7891 39.25ZM84.0547 40V39.2969L86.6953 36.4062C87.0052 36.0677 87.2604 35.7734 87.4609 35.5234C87.6615 35.2708 87.8099 35.0339 87.9063 34.8125C88.0052 34.5885 88.0547 34.3542 88.0547 34.1094C88.0547 33.8281 87.987 33.5846 87.8516 33.3789C87.7188 33.1732 87.5365 33.0143 87.3047 32.9023C87.0729 32.7904 86.8125 32.7344 86.5234 32.7344C86.2161 32.7344 85.9479 32.7982 85.7188 32.9258C85.4922 33.0508 85.3164 33.2266 85.1914 33.4531C85.069 33.6797 85.0078 33.9453 85.0078 34.25H84.0859C84.0859 33.7812 84.194 33.3698 84.4102 33.0156C84.6263 32.6615 84.9206 32.3854 85.293 32.1875C85.668 31.9896 86.0885 31.8906 86.5547 31.8906C87.0234 31.8906 87.4388 31.9896 87.8008 32.1875C88.1628 32.3854 88.4466 32.6523 88.6523 32.9883C88.8581 33.3242 88.9609 33.6979 88.9609 34.1094C88.9609 34.4036 88.9076 34.6914 88.8008 34.9727C88.6966 35.2513 88.5143 35.5625 88.2539 35.9062C87.9961 36.2474 87.638 36.6641 87.1797 37.1562L85.3828 39.0781V39.1406H89.1016V40H84.0547ZM90.7148 40V39.2969L93.3555 36.4062C93.6654 36.0677 93.9206 35.7734 94.1211 35.5234C94.3216 35.2708 94.4701 35.0339 94.5664 34.8125C94.6654 34.5885 94.7148 34.3542 94.7148 34.1094C94.7148 33.8281 94.6471 33.5846 94.5117 33.3789C94.3789 33.1732 94.1966 33.0143 93.9648 32.9023C93.7331 32.7904 93.4727 32.7344 93.1836 32.7344C92.8763 32.7344 92.6081 32.7982 92.3789 32.9258C92.1523 33.0508 91.9766 33.2266 91.8516 33.4531C91.7292 33.6797 91.668 33.9453 91.668 34.25H90.7461C90.7461 33.7812 90.8542 33.3698 91.0703 33.0156C91.2865 32.6615 91.5807 32.3854 91.9531 32.1875C92.3281 31.9896 92.7487 31.8906 93.2148 31.8906C93.6836 31.8906 94.099 31.9896 94.4609 32.1875C94.8229 32.3854 95.1068 32.6523 95.3125 32.9883C95.5182 33.3242 95.6211 33.6979 95.6211 34.1094C95.6211 34.4036 95.5677 34.6914 95.4609 34.9727C95.3568 35.2513 95.1745 35.5625 94.9141 35.9062C94.6562 36.2474 94.2982 36.6641 93.8398 37.1562L92.043 39.0781V39.1406H95.7617V40H90.7148ZM102.734 37.7187C102.419 37.7187 102.132 37.6419 101.871 37.4883C101.611 37.332 101.402 37.1237 101.246 36.8633C101.092 36.6029 101.016 36.3151 101.016 36C101.016 35.6823 101.092 35.3945 101.246 35.1367C101.402 34.8763 101.611 34.6693 101.871 34.5156C102.132 34.3594 102.419 34.2812 102.734 34.2812C103.052 34.2812 103.34 34.3594 103.598 34.5156C103.858 34.6693 104.065 34.8763 104.219 35.1367C104.375 35.3945 104.453 35.6823 104.453 36C104.453 36.3151 104.375 36.6029 104.219 36.8633C104.065 37.1237 103.858 37.332 103.598 37.4883C103.34 37.6419 103.052 37.7187 102.734 37.7187ZM112.562 32V40H111.594V33.0156H111.547L109.594 34.3125V33.3281L111.594 32H112.562ZM114.676 38.3594V37.5625L118.191 32H118.77V33.2344H118.379L115.723 37.4375V37.5H120.457V38.3594H114.676ZM118.441 40V38.1172V37.7461V32H119.363V40H118.441ZM122.608 38.9766C122.416 38.9766 122.25 38.9076 122.112 38.7695C121.974 38.6315 121.905 38.4661 121.905 38.2734C121.905 38.0807 121.974 37.9154 122.112 37.7773C122.25 37.6393 122.416 37.5703 122.608 37.5703C122.801 37.5703 122.966 37.6393 123.104 37.7773C123.243 37.9154 123.312 38.0807 123.312 38.2734C123.312 38.401 123.279 38.5182 123.214 38.625C123.151 38.7318 123.067 38.8177 122.96 38.8828C122.856 38.9453 122.739 38.9766 122.608 38.9766ZM122.608 34.9297C122.416 34.9297 122.25 34.8607 122.112 34.7227C121.974 34.5846 121.905 34.4193 121.905 34.2266C121.905 34.0339 121.974 33.8685 122.112 33.7305C122.25 33.5924 122.416 33.5234 122.608 33.5234C122.801 33.5234 122.966 33.5924 123.104 33.7305C123.243 33.8685 123.312 34.0339 123.312 34.2266C123.312 34.3542 123.279 34.4714 123.214 34.5781C123.151 34.6849 123.067 34.7708 122.96 34.8359C122.856 34.8984 122.739 34.9297 122.608 34.9297ZM124.95 40V39.2969L127.591 36.4062C127.901 36.0677 128.156 35.7734 128.356 35.5234C128.557 35.2708 128.705 35.0339 128.802 34.8125C128.901 34.5885 128.95 34.3542 128.95 34.1094C128.95 33.8281 128.882 33.5846 128.747 33.3789C128.614 33.1732 128.432 33.0143 128.2 32.9023C127.968 32.7904 127.708 32.7344 127.419 32.7344C127.112 32.7344 126.843 32.7982 126.614 32.9258C126.388 33.0508 126.212 33.2266 126.087 33.4531C125.965 33.6797 125.903 33.9453 125.903 34.25H124.981C124.981 33.7812 125.09 33.3698 125.306 33.0156C125.522 32.6615 125.816 32.3854 126.188 32.1875C126.563 31.9896 126.984 31.8906 127.45 31.8906C127.919 31.8906 128.334 31.9896 128.696 32.1875C129.058 32.3854 129.342 32.6523 129.548 32.9883C129.754 33.3242 129.856 33.6979 129.856 34.1094C129.856 34.4036 129.803 34.6914 129.696 34.9727C129.592 35.2513 129.41 35.5625 129.149 35.9062C128.892 36.2474 128.534 36.6641 128.075 37.1562L126.278 39.0781V39.1406H129.997V40H124.95ZM131.61 40V39.2969L134.251 36.4062C134.561 36.0677 134.816 35.7734 135.017 35.5234C135.217 35.2708 135.366 35.0339 135.462 34.8125C135.561 34.5885 135.61 34.3542 135.61 34.1094C135.61 33.8281 135.543 33.5846 135.407 33.3789C135.274 33.1732 135.092 33.0143 134.86 32.9023C134.629 32.7904 134.368 32.7344 134.079 32.7344C133.772 32.7344 133.504 32.7982 133.274 32.9258C133.048 33.0508 132.872 33.2266 132.747 33.4531C132.625 33.6797 132.563 33.9453 132.563 34.25H131.642C131.642 33.7812 131.75 33.3698 131.966 33.0156C132.182 32.6615 132.476 32.3854 132.849 32.1875C133.224 31.9896 133.644 31.8906 134.11 31.8906C134.579 31.8906 134.994 31.9896 135.356 32.1875C135.718 32.3854 136.002 32.6523 136.208 32.9883C136.414 33.3242 136.517 33.6979 136.517 34.1094C136.517 34.4036 136.463 34.6914 136.356 34.9727C136.252 35.2513 136.07 35.5625 135.81 35.9062C135.552 36.2474 135.194 36.6641 134.735 37.1562L132.938 39.0781V39.1406H136.657V40H131.61Z"
                                fill="#667085" />
                            <rect x="32.5" y="0.5" width="383" height="51" rx="3.5"
                                stroke="#E4E7EC" />
                        </svg>
                        <svg width="100%" height="52" viewBox="0 0 416 52" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <rect x="0.5" y="18.5" width="15" height="15" rx="7.5"
                                fill="#F9FAFB" />
                            <rect x="0.5" y="18.5" width="15" height="15" rx="7.5"
                                stroke="#D0D5DD" />
                            <rect width="1" height="16" transform="matrix(4.37114e-08 1 1 -4.37114e-08 16 25.5)"
                                fill="#D0D5DD" />
                            <rect x="32.5" y="0.5" width="383" height="51" rx="3.5"
                                fill="#F9FAFB" />
                            <path
                                d="M44.7642 12.5455H45.9091V19.304C45.9091 19.9072 45.7983 20.4196 45.5767 20.8413C45.3551 21.2629 45.0427 21.583 44.6396 21.8015C44.2364 22.02 43.7609 22.1293 43.2131 22.1293C42.696 22.1293 42.2359 22.0354 41.8327 21.8477C41.4296 21.6568 41.1126 21.386 40.8817 21.0352C40.6509 20.6843 40.5355 20.2673 40.5355 19.7841H41.6619C41.6619 20.0518 41.7281 20.2857 41.8604 20.4858C41.9959 20.6828 42.1805 20.8366 42.4144 20.9474C42.6483 21.0582 42.9145 21.1136 43.2131 21.1136C43.5424 21.1136 43.8224 21.0444 44.0533 20.9059C44.2841 20.7674 44.4595 20.5643 44.5795 20.2965C44.7027 20.0257 44.7642 19.6948 44.7642 19.304V12.5455ZM50.1424 22.1662C49.6931 22.1662 49.2853 22.0816 48.919 21.9123C48.5528 21.7399 48.262 21.4922 48.0465 21.169C47.8311 20.8428 47.7234 20.4489 47.7234 19.9872C47.7234 19.581 47.8034 19.2517 47.9634 18.9993C48.1235 18.7438 48.3374 18.5438 48.6051 18.3991C48.8729 18.2545 49.1683 18.1468 49.4915 18.076C49.8177 18.0021 50.1455 17.9437 50.4748 17.9006C50.9057 17.8452 51.255 17.8036 51.5227 17.7759C51.7936 17.7451 51.9905 17.6944 52.1136 17.6236C52.2398 17.5528 52.3029 17.4297 52.3029 17.2543V17.2173C52.3029 16.7618 52.1783 16.4079 51.929 16.1555C51.6828 15.9032 51.3088 15.777 50.8072 15.777C50.2871 15.777 49.8793 15.8909 49.5838 16.1186C49.2884 16.3464 49.0806 16.5895 48.9606 16.848L47.9265 16.4787C48.1112 16.0478 48.3574 15.7124 48.6651 15.4723C48.976 15.2292 49.3145 15.0599 49.6808 14.9645C50.0501 14.866 50.4132 14.8168 50.7702 14.8168C50.998 14.8168 51.2596 14.8445 51.555 14.8999C51.8536 14.9522 52.1413 15.0614 52.4183 15.2276C52.6984 15.3938 52.9308 15.6446 53.1154 15.9801C53.3001 16.3156 53.3924 16.7649 53.3924 17.3281V22H52.3029V21.0398H52.2475C52.1737 21.1937 52.0505 21.3583 51.8782 21.5337C51.7058 21.7092 51.4766 21.8584 51.1903 21.9815C50.9041 22.1046 50.5548 22.1662 50.1424 22.1662ZM50.3086 21.1875C50.7395 21.1875 51.1026 21.1029 51.3981 20.9336C51.6966 20.7643 51.9213 20.5458 52.0721 20.2781C52.226 20.0103 52.3029 19.7287 52.3029 19.4332V18.4361C52.2567 18.4915 52.1552 18.5423 51.9982 18.5884C51.8443 18.6315 51.6658 18.67 51.4627 18.7038C51.2627 18.7346 51.0672 18.7623 50.8764 18.7869C50.6887 18.8085 50.5363 18.8269 50.4194 18.8423C50.1362 18.8793 49.8716 18.9393 49.6254 19.0224C49.3822 19.1024 49.1853 19.224 49.0344 19.3871C48.8867 19.5471 48.8129 19.7656 48.8129 20.0426C48.8129 20.4212 48.9529 20.7074 49.233 20.9013C49.5161 21.0921 49.8746 21.1875 50.3086 21.1875ZM56.4704 17.7344V22H55.3809V14.9091H56.4335V16.017H56.5258C56.692 15.657 56.9444 15.3677 57.2829 15.1491C57.6215 14.9276 58.0585 14.8168 58.594 14.8168C59.0741 14.8168 59.4942 14.9152 59.8543 15.1122C60.2144 15.3061 60.4945 15.6016 60.6945 15.9986C60.8946 16.3925 60.9946 16.8911 60.9946 17.4943V22H59.9051V17.5682C59.9051 17.0111 59.7604 16.5772 59.4711 16.2663C59.1818 15.9524 58.7848 15.7955 58.2801 15.7955C57.9323 15.7955 57.6215 15.8709 57.3476 16.0217C57.0767 16.1725 56.8628 16.3925 56.7059 16.6818C56.5489 16.9711 56.4704 17.322 56.4704 17.7344ZM65.9585 22.1477C65.2752 22.1477 64.6858 21.9969 64.1903 21.6953C63.6979 21.3906 63.3178 20.9659 63.0501 20.4212C62.7854 19.8733 62.6531 19.2363 62.6531 18.5099C62.6531 17.7836 62.7854 17.1435 63.0501 16.5895C63.3178 16.0324 63.6902 15.5985 64.1673 15.2876C64.6474 14.9737 65.2075 14.8168 65.8477 14.8168C66.217 14.8168 66.5817 14.8783 66.9418 15.0014C67.3018 15.1245 67.6296 15.3246 67.9251 15.6016C68.2205 15.8755 68.456 16.2386 68.6314 16.6911C68.8068 17.1435 68.8945 17.7005 68.8945 18.3622V18.8239H63.4286V17.8821H67.7866C67.7866 17.482 67.7066 17.125 67.5465 16.8111C67.3896 16.4972 67.1649 16.2494 66.8725 16.0678C66.5832 15.8862 66.2416 15.7955 65.8477 15.7955C65.4137 15.7955 65.0382 15.9032 64.7212 16.1186C64.4073 16.331 64.1657 16.608 63.9964 16.9496C63.8272 17.2912 63.7425 17.6574 63.7425 18.0483V18.6761C63.7425 19.2116 63.8349 19.6656 64.0195 20.038C64.2073 20.4073 64.4673 20.6889 64.7997 20.8828C65.1321 21.0736 65.5183 21.169 65.9585 21.169C66.2447 21.169 66.5032 21.129 66.734 21.049C66.9679 20.9659 67.1695 20.8428 67.3388 20.6797C67.508 20.5135 67.6388 20.3073 67.7312 20.0611L68.7837 20.3565C68.6729 20.7135 68.4867 21.0275 68.2251 21.2983C67.9635 21.5661 67.6404 21.7753 67.2557 21.9261C66.871 22.0739 66.4386 22.1477 65.9585 22.1477ZM81.9638 15.5H80.8189C80.7512 15.1707 80.6327 14.8814 80.4634 14.6321C80.2972 14.3828 80.0941 14.1735 79.854 14.0043C79.6171 13.8319 79.3539 13.7027 79.0646 13.6165C78.7753 13.5303 78.4737 13.4872 78.1598 13.4872C77.5874 13.4872 77.0688 13.6319 76.604 13.9212C76.1424 14.2105 75.7746 14.6367 75.5007 15.1999C75.2299 15.7631 75.0945 16.4541 75.0945 17.2727C75.0945 18.0914 75.2299 18.7823 75.5007 19.3455C75.7746 19.9087 76.1424 20.335 76.604 20.6243C77.0688 20.9136 77.5874 21.0582 78.1598 21.0582C78.4737 21.0582 78.7753 21.0152 79.0646 20.929C79.3539 20.8428 79.6171 20.7151 79.854 20.5458C80.0941 20.3735 80.2972 20.1626 80.4634 19.9134C80.6327 19.661 80.7512 19.3717 80.8189 19.0455H81.9638C81.8776 19.5286 81.7206 19.9611 81.4929 20.3427C81.2652 20.7243 80.982 21.049 80.6435 21.3168C80.3049 21.5814 79.9248 21.783 79.5032 21.9215C79.0846 22.06 78.6368 22.1293 78.1598 22.1293C77.3535 22.1293 76.6364 21.9323 76.0085 21.5384C75.3807 21.1444 74.8867 20.5843 74.5266 19.858C74.1665 19.1316 73.9865 18.2699 73.9865 17.2727C73.9865 16.2756 74.1665 15.4138 74.5266 14.6875C74.8867 13.9612 75.3807 13.401 76.0085 13.0071C76.6364 12.6132 77.3535 12.4162 78.1598 12.4162C78.6368 12.4162 79.0846 12.4854 79.5032 12.6239C79.9248 12.7624 80.3049 12.9656 80.6435 13.2333C80.982 13.498 81.2652 13.8211 81.4929 14.2028C81.7206 14.5813 81.8776 15.0137 81.9638 15.5ZM86.5468 22.1477C85.9066 22.1477 85.345 21.9954 84.8618 21.6907C84.3817 21.386 84.0062 20.9598 83.7354 20.4119C83.4676 19.8641 83.3337 19.224 83.3337 18.4915C83.3337 17.7528 83.4676 17.1081 83.7354 16.5572C84.0062 16.0063 84.3817 15.5785 84.8618 15.2738C85.345 14.9691 85.9066 14.8168 86.5468 14.8168C87.1869 14.8168 87.7471 14.9691 88.2272 15.2738C88.7104 15.5785 89.0858 16.0063 89.3536 16.5572C89.6244 17.1081 89.7599 17.7528 89.7599 18.4915C89.7599 19.224 89.6244 19.8641 89.3536 20.4119C89.0858 20.9598 88.7104 21.386 88.2272 21.6907C87.7471 21.9954 87.1869 22.1477 86.5468 22.1477ZM86.5468 21.169C87.0331 21.169 87.4331 21.0444 87.7471 20.7951C88.061 20.5458 88.2934 20.218 88.4442 19.8118C88.595 19.4055 88.6704 18.9654 88.6704 18.4915C88.6704 18.0175 88.595 17.5759 88.4442 17.1665C88.2934 16.7572 88.061 16.4264 87.7471 16.174C87.4331 15.9216 87.0331 15.7955 86.5468 15.7955C86.0605 15.7955 85.6604 15.9216 85.3465 16.174C85.0326 16.4264 84.8002 16.7572 84.6494 17.1665C84.4986 17.5759 84.4232 18.0175 84.4232 18.4915C84.4232 18.9654 84.4986 19.4055 84.6494 19.8118C84.8002 20.218 85.0326 20.5458 85.3465 20.7951C85.6604 21.0444 86.0605 21.169 86.5468 21.169ZM94.3036 22.1477C93.6635 22.1477 93.1018 21.9954 92.6186 21.6907C92.1385 21.386 91.763 20.9598 91.4922 20.4119C91.2244 19.8641 91.0906 19.224 91.0906 18.4915C91.0906 17.7528 91.2244 17.1081 91.4922 16.5572C91.763 16.0063 92.1385 15.5785 92.6186 15.2738C93.1018 14.9691 93.6635 14.8168 94.3036 14.8168C94.9438 14.8168 95.5039 14.9691 95.984 15.2738C96.4672 15.5785 96.8427 16.0063 97.1104 16.5572C97.3813 17.1081 97.5167 17.7528 97.5167 18.4915C97.5167 19.224 97.3813 19.8641 97.1104 20.4119C96.8427 20.9598 96.4672 21.386 95.984 21.6907C95.5039 21.9954 94.9438 22.1477 94.3036 22.1477ZM94.3036 21.169C94.7899 21.169 95.19 21.0444 95.5039 20.7951C95.8178 20.5458 96.0502 20.218 96.201 19.8118C96.3518 19.4055 96.4272 18.9654 96.4272 18.4915C96.4272 18.0175 96.3518 17.5759 96.201 17.1665C96.0502 16.7572 95.8178 16.4264 95.5039 16.174C95.19 15.9216 94.7899 15.7955 94.3036 15.7955C93.8174 15.7955 93.4173 15.9216 93.1033 16.174C92.7894 16.4264 92.5571 16.7572 92.4062 17.1665C92.2554 17.5759 92.18 18.0175 92.18 18.4915C92.18 18.9654 92.2554 19.4055 92.4062 19.8118C92.5571 20.218 92.7894 20.5458 93.1033 20.7951C93.4173 21.0444 93.8174 21.169 94.3036 21.169ZM99.1798 24.6591V14.9091H100.232V16.0355H100.362C100.442 15.9124 100.552 15.7554 100.694 15.5646C100.839 15.3707 101.045 15.1984 101.313 15.0476C101.583 14.8937 101.95 14.8168 102.411 14.8168C103.008 14.8168 103.535 14.966 103.99 15.2646C104.446 15.5631 104.801 15.9863 105.057 16.5341C105.312 17.0819 105.44 17.7282 105.44 18.473C105.44 19.224 105.312 19.8749 105.057 20.4258C104.801 20.9736 104.447 21.3983 103.995 21.6999C103.542 21.9985 103.021 22.1477 102.43 22.1477C101.974 22.1477 101.61 22.0723 101.336 21.9215C101.062 21.7676 100.851 21.5937 100.703 21.3999C100.555 21.2029 100.442 21.0398 100.362 20.9105H100.269V24.6591H99.1798ZM100.251 18.4545C100.251 18.9901 100.329 19.4625 100.486 19.8718C100.643 20.2781 100.872 20.5966 101.174 20.8274C101.476 21.0552 101.845 21.169 102.282 21.169C102.738 21.169 103.118 21.049 103.422 20.8089C103.73 20.5658 103.961 20.2396 104.115 19.8303C104.272 19.4179 104.35 18.9593 104.35 18.4545C104.35 17.956 104.273 17.5066 104.119 17.1065C103.969 16.7034 103.739 16.3848 103.432 16.1509C103.127 15.9139 102.744 15.7955 102.282 15.7955C101.839 15.7955 101.466 15.9078 101.165 16.1325C100.863 16.354 100.636 16.6649 100.482 17.065C100.328 17.462 100.251 17.9252 100.251 18.4545ZM110.075 22.1477C109.391 22.1477 108.802 21.9969 108.307 21.6953C107.814 21.3906 107.434 20.9659 107.166 20.4212C106.902 19.8733 106.769 19.2363 106.769 18.5099C106.769 17.7836 106.902 17.1435 107.166 16.5895C107.434 16.0324 107.806 15.5985 108.283 15.2876C108.764 14.9737 109.324 14.8168 109.964 14.8168C110.333 14.8168 110.698 14.8783 111.058 15.0014C111.418 15.1245 111.746 15.3246 112.041 15.6016C112.337 15.8755 112.572 16.2386 112.748 16.6911C112.923 17.1435 113.011 17.7005 113.011 18.3622V18.8239H107.545V17.8821H111.903C111.903 17.482 111.823 17.125 111.663 16.8111C111.506 16.4972 111.281 16.2494 110.989 16.0678C110.699 15.8862 110.358 15.7955 109.964 15.7955C109.53 15.7955 109.154 15.9032 108.837 16.1186C108.524 16.331 108.282 16.608 108.113 16.9496C107.943 17.2912 107.859 17.6574 107.859 18.0483V18.6761C107.859 19.2116 107.951 19.6656 108.136 20.038C108.323 20.4073 108.584 20.6889 108.916 20.8828C109.248 21.0736 109.635 21.169 110.075 21.169C110.361 21.169 110.619 21.129 110.85 21.049C111.084 20.9659 111.286 20.8428 111.455 20.6797C111.624 20.5135 111.755 20.3073 111.847 20.0611L112.9 20.3565C112.789 20.7135 112.603 21.0275 112.341 21.2983C112.08 21.5661 111.757 21.7753 111.372 21.9261C110.987 22.0739 110.555 22.1477 110.075 22.1477ZM114.668 22V14.9091H115.721V15.9801H115.794C115.924 15.6293 116.158 15.3446 116.496 15.1261C116.835 14.9076 117.216 14.7983 117.641 14.7983C117.721 14.7983 117.821 14.7998 117.941 14.8029C118.061 14.806 118.152 14.8106 118.214 14.8168V15.9247C118.177 15.9155 118.092 15.9016 117.96 15.8832C117.83 15.8616 117.693 15.8509 117.549 15.8509C117.204 15.8509 116.896 15.9232 116.625 16.0678C116.358 16.2094 116.145 16.4064 115.988 16.6587C115.834 16.908 115.758 17.1927 115.758 17.5128V22H114.668Z"
                                fill="#0086C9" />
                            <path
                                d="M133.17 12.5455H134.315V18.8054C134.315 19.4517 134.162 20.0288 133.858 20.5366C133.556 21.0413 133.13 21.4399 132.579 21.7322C132.028 22.0215 131.382 22.1662 130.64 22.1662C129.898 22.1662 129.252 22.0215 128.701 21.7322C128.15 21.4399 127.722 21.0413 127.418 20.5366C127.116 20.0288 126.965 19.4517 126.965 18.8054V12.5455H128.11V18.7131C128.11 19.1747 128.212 19.5856 128.415 19.9457C128.618 20.3027 128.907 20.5843 129.283 20.7905C129.661 20.9936 130.114 21.0952 130.64 21.0952C131.166 21.0952 131.619 20.9936 131.997 20.7905C132.376 20.5843 132.665 20.3027 132.865 19.9457C133.068 19.5856 133.17 19.1747 133.17 18.7131V12.5455ZM136.453 24.6591V14.9091H137.506V16.0355H137.635C137.715 15.9124 137.826 15.7554 137.967 15.5646C138.112 15.3707 138.318 15.1984 138.586 15.0476C138.857 14.8937 139.223 14.8168 139.685 14.8168C140.282 14.8168 140.808 14.966 141.264 15.2646C141.719 15.5631 142.075 15.9863 142.33 16.5341C142.585 17.0819 142.713 17.7282 142.713 18.473C142.713 19.224 142.585 19.8749 142.33 20.4258C142.075 20.9736 141.721 21.3983 141.268 21.6999C140.816 21.9985 140.294 22.1477 139.703 22.1477C139.248 22.1477 138.883 22.0723 138.609 21.9215C138.335 21.7676 138.124 21.5937 137.977 21.3999C137.829 21.2029 137.715 21.0398 137.635 20.9105H137.543V24.6591H136.453ZM137.524 18.4545C137.524 18.9901 137.603 19.4625 137.76 19.8718C137.917 20.2781 138.146 20.5966 138.448 20.8274C138.749 21.0552 139.118 21.169 139.555 21.169C140.011 21.169 140.391 21.049 140.696 20.8089C141.004 20.5658 141.234 20.2396 141.388 19.8303C141.545 19.4179 141.624 18.9593 141.624 18.4545C141.624 17.956 141.547 17.5066 141.393 17.1065C141.242 16.7034 141.013 16.3848 140.705 16.1509C140.4 15.9139 140.017 15.7955 139.555 15.7955C139.112 15.7955 138.74 15.9078 138.438 16.1325C138.137 16.354 137.909 16.6649 137.755 17.065C137.601 17.462 137.524 17.9252 137.524 18.4545ZM147.053 22.1477C146.462 22.1477 145.94 21.9985 145.488 21.6999C145.035 21.3983 144.681 20.9736 144.426 20.4258C144.17 19.8749 144.043 19.224 144.043 18.473C144.043 17.7282 144.17 17.0819 144.426 16.5341C144.681 15.9863 145.037 15.5631 145.492 15.2646C145.948 14.966 146.474 14.8168 147.071 14.8168C147.533 14.8168 147.897 14.8937 148.165 15.0476C148.436 15.1984 148.642 15.3707 148.784 15.5646C148.928 15.7554 149.041 15.9124 149.121 16.0355H149.213V12.5455H150.303V22H149.25V20.9105H149.121C149.041 21.0398 148.927 21.2029 148.779 21.3999C148.631 21.5937 148.421 21.7676 148.147 21.9215C147.873 22.0723 147.508 22.1477 147.053 22.1477ZM147.2 21.169C147.637 21.169 148.007 21.0552 148.308 20.8274C148.61 20.5966 148.839 20.2781 148.996 19.8718C149.153 19.4625 149.232 18.9901 149.232 18.4545C149.232 17.9252 149.155 17.462 149.001 17.065C148.847 16.6649 148.619 16.354 148.318 16.1325C148.016 15.9078 147.644 15.7955 147.2 15.7955C146.739 15.7955 146.354 15.9139 146.046 16.1509C145.742 16.3848 145.512 16.7034 145.358 17.1065C145.208 17.5066 145.132 17.956 145.132 18.4545C145.132 18.9593 145.209 19.4179 145.363 19.8303C145.52 20.2396 145.751 20.5658 146.055 20.8089C146.363 21.049 146.745 21.169 147.2 21.169ZM154.536 22.1662C154.087 22.1662 153.679 22.0816 153.313 21.9123C152.946 21.7399 152.656 21.4922 152.44 21.169C152.225 20.8428 152.117 20.4489 152.117 19.9872C152.117 19.581 152.197 19.2517 152.357 18.9993C152.517 18.7438 152.731 18.5438 152.999 18.3991C153.266 18.2545 153.562 18.1468 153.885 18.076C154.211 18.0021 154.539 17.9437 154.868 17.9006C155.299 17.8452 155.649 17.8036 155.916 17.7759C156.187 17.7451 156.384 17.6944 156.507 17.6236C156.633 17.5528 156.696 17.4297 156.696 17.2543V17.2173C156.696 16.7618 156.572 16.4079 156.323 16.1555C156.076 15.9032 155.702 15.777 155.201 15.777C154.681 15.777 154.273 15.8909 153.977 16.1186C153.682 16.3464 153.474 16.5895 153.354 16.848L152.32 16.4787C152.505 16.0478 152.751 15.7124 153.059 15.4723C153.37 15.2292 153.708 15.0599 154.074 14.9645C154.444 14.866 154.807 14.8168 155.164 14.8168C155.392 14.8168 155.653 14.8445 155.949 14.8999C156.247 14.9522 156.535 15.0614 156.812 15.2276C157.092 15.3938 157.324 15.6446 157.509 15.9801C157.694 16.3156 157.786 16.7649 157.786 17.3281V22H156.696V21.0398H156.641C156.567 21.1937 156.444 21.3583 156.272 21.5337C156.099 21.7092 155.87 21.8584 155.584 21.9815C155.298 22.1046 154.948 22.1662 154.536 22.1662ZM154.702 21.1875C155.133 21.1875 155.496 21.1029 155.792 20.9336C156.09 20.7643 156.315 20.5458 156.466 20.2781C156.62 20.0103 156.696 19.7287 156.696 19.4332V18.4361C156.65 18.4915 156.549 18.5423 156.392 18.5884C156.238 18.6315 156.059 18.67 155.856 18.7038C155.656 18.7346 155.461 18.7623 155.27 18.7869C155.082 18.8085 154.93 18.8269 154.813 18.8423C154.53 18.8793 154.265 18.9393 154.019 19.0224C153.776 19.1024 153.579 19.224 153.428 19.3871C153.28 19.5471 153.206 19.7656 153.206 20.0426C153.206 20.4212 153.346 20.7074 153.627 20.9013C153.91 21.0921 154.268 21.1875 154.702 21.1875ZM162.858 14.9091V15.8324H159.184V14.9091H162.858ZM160.255 13.2102H161.344V19.9688C161.344 20.2765 161.389 20.5073 161.478 20.6612C161.57 20.812 161.687 20.9136 161.829 20.9659C161.973 21.0152 162.126 21.0398 162.286 21.0398C162.406 21.0398 162.504 21.0336 162.581 21.0213C162.658 21.0059 162.72 20.9936 162.766 20.9844L162.988 21.9631C162.914 21.9908 162.811 22.0185 162.678 22.0462C162.546 22.0769 162.378 22.0923 162.175 22.0923C161.867 22.0923 161.566 22.0262 161.27 21.8938C160.978 21.7615 160.735 21.5599 160.541 21.2891C160.35 21.0182 160.255 20.6766 160.255 20.2642V13.2102ZM167.394 22.1477C166.711 22.1477 166.121 21.9969 165.626 21.6953C165.133 21.3906 164.753 20.9659 164.486 20.4212C164.221 19.8733 164.089 19.2363 164.089 18.5099C164.089 17.7836 164.221 17.1435 164.486 16.5895C164.753 16.0324 165.126 15.5985 165.603 15.2876C166.083 14.9737 166.643 14.8168 167.283 14.8168C167.653 14.8168 168.017 14.8783 168.377 15.0014C168.737 15.1245 169.065 15.3246 169.361 15.6016C169.656 15.8755 169.892 16.2386 170.067 16.6911C170.242 17.1435 170.33 17.7005 170.33 18.3622V18.8239H164.864V17.8821H169.222C169.222 17.482 169.142 17.125 168.982 16.8111C168.825 16.4972 168.6 16.2494 168.308 16.0678C168.019 15.8862 167.677 15.7955 167.283 15.7955C166.849 15.7955 166.474 15.9032 166.157 16.1186C165.843 16.331 165.601 16.608 165.432 16.9496C165.263 17.2912 165.178 17.6574 165.178 18.0483V18.6761C165.178 19.2116 165.27 19.6656 165.455 20.038C165.643 20.4073 165.903 20.6889 166.235 20.8828C166.568 21.0736 166.954 21.169 167.394 21.169C167.68 21.169 167.939 21.129 168.17 21.049C168.403 20.9659 168.605 20.8428 168.774 20.6797C168.944 20.5135 169.074 20.3073 169.167 20.0611L170.219 20.3565C170.108 20.7135 169.922 21.0275 169.661 21.2983C169.399 21.5661 169.076 21.7753 168.691 21.9261C168.307 22.0739 167.874 22.1477 167.394 22.1477ZM174.665 22.1477C174.074 22.1477 173.552 21.9985 173.1 21.6999C172.648 21.3983 172.294 20.9736 172.038 20.4258C171.783 19.8749 171.655 19.224 171.655 18.473C171.655 17.7282 171.783 17.0819 172.038 16.5341C172.294 15.9863 172.649 15.5631 173.105 15.2646C173.56 14.966 174.086 14.8168 174.683 14.8168C175.145 14.8168 175.51 14.8937 175.778 15.0476C176.048 15.1984 176.255 15.3707 176.396 15.5646C176.541 15.7554 176.653 15.9124 176.733 16.0355H176.825V12.5455H177.915V22H176.862V20.9105H176.733C176.653 21.0398 176.539 21.2029 176.392 21.3999C176.244 21.5937 176.033 21.7676 175.759 21.9215C175.485 22.0723 175.12 22.1477 174.665 22.1477ZM174.813 21.169C175.25 21.169 175.619 21.0552 175.921 20.8274C176.222 20.5966 176.452 20.2781 176.608 19.8718C176.765 19.4625 176.844 18.9901 176.844 18.4545C176.844 17.9252 176.767 17.462 176.613 17.065C176.459 16.6649 176.231 16.354 175.93 16.1325C175.628 15.9078 175.256 15.7955 174.813 15.7955C174.351 15.7955 173.966 15.9139 173.659 16.1509C173.354 16.3848 173.125 16.7034 172.971 17.1065C172.82 17.5066 172.744 17.956 172.744 18.4545C172.744 18.9593 172.821 19.4179 172.975 19.8303C173.132 20.2396 173.363 20.5658 173.668 20.8089C173.976 21.049 174.357 21.169 174.813 21.169ZM186.802 14.9091V15.8324H183.127V14.9091H186.802ZM184.198 13.2102H185.287V19.9688C185.287 20.2765 185.332 20.5073 185.421 20.6612C185.514 20.812 185.631 20.9136 185.772 20.9659C185.917 21.0152 186.069 21.0398 186.229 21.0398C186.349 21.0398 186.448 21.0336 186.525 21.0213C186.602 21.0059 186.663 20.9936 186.709 20.9844L186.931 21.9631C186.857 21.9908 186.754 22.0185 186.622 22.0462C186.489 22.0769 186.322 22.0923 186.118 22.0923C185.811 22.0923 185.509 22.0262 185.214 21.8938C184.921 21.7615 184.678 21.5599 184.484 21.2891C184.293 21.0182 184.198 20.6766 184.198 20.2642V13.2102ZM189.682 17.7344V22H188.593V12.5455H189.682V16.017H189.775C189.941 15.6508 190.19 15.36 190.523 15.1445C190.858 14.926 191.304 14.8168 191.861 14.8168C192.345 14.8168 192.768 14.9137 193.131 15.1076C193.494 15.2984 193.776 15.5923 193.976 15.9893C194.179 16.3833 194.28 16.8849 194.28 17.4943V22H193.191V17.5682C193.191 17.005 193.045 16.5695 192.752 16.2617C192.463 15.9509 192.061 15.7955 191.547 15.7955C191.19 15.7955 190.87 15.8709 190.587 16.0217C190.307 16.1725 190.086 16.3925 189.922 16.6818C189.762 16.9711 189.682 17.322 189.682 17.7344ZM196.274 22V14.9091H197.363V22H196.274ZM196.828 13.7273C196.615 13.7273 196.432 13.6549 196.278 13.5103C196.127 13.3656 196.052 13.1918 196.052 12.9886C196.052 12.7855 196.127 12.6116 196.278 12.467C196.432 12.3223 196.615 12.25 196.828 12.25C197.04 12.25 197.221 12.3223 197.372 12.467C197.526 12.6116 197.603 12.7855 197.603 12.9886C197.603 13.1918 197.526 13.3656 197.372 13.5103C197.221 13.6549 197.04 13.7273 196.828 13.7273ZM204.381 16.4972L203.403 16.7741C203.341 16.611 203.25 16.4525 203.13 16.2987C203.013 16.1417 202.853 16.0124 202.65 15.9109C202.447 15.8093 202.187 15.7585 201.87 15.7585C201.436 15.7585 201.074 15.8585 200.785 16.0586C200.499 16.2556 200.356 16.5064 200.356 16.8111C200.356 17.0819 200.454 17.2958 200.651 17.4528C200.848 17.6097 201.156 17.7405 201.574 17.8452L202.627 18.1037C203.261 18.2576 203.733 18.493 204.044 18.81C204.355 19.1239 204.51 19.5286 204.51 20.0241C204.51 20.4304 204.394 20.7936 204.16 21.1136C203.929 21.4337 203.606 21.6861 203.19 21.8707C202.775 22.0554 202.291 22.1477 201.741 22.1477C201.017 22.1477 200.419 21.9908 199.945 21.6768C199.471 21.3629 199.171 20.9044 199.045 20.3011L200.079 20.0426C200.177 20.4242 200.363 20.7105 200.637 20.9013C200.914 21.0921 201.276 21.1875 201.722 21.1875C202.23 21.1875 202.633 21.0798 202.932 20.8643C203.233 20.6458 203.384 20.3842 203.384 20.0795C203.384 19.8333 203.298 19.6271 203.126 19.4609C202.953 19.2917 202.689 19.1655 202.331 19.0824L201.15 18.8054C200.5 18.6515 200.023 18.413 199.719 18.0898C199.417 17.7636 199.266 17.3558 199.266 16.8665C199.266 16.4664 199.378 16.1125 199.603 15.8047C199.831 15.4969 200.14 15.2553 200.531 15.0799C200.925 14.9045 201.371 14.8168 201.87 14.8168C202.572 14.8168 203.122 14.9706 203.523 15.2784C203.926 15.5862 204.212 15.9924 204.381 16.4972ZM211.099 12.5455V22H209.954V12.5455H211.099ZM214.337 17.7344V22H213.247V14.9091H214.3V16.017H214.392C214.558 15.657 214.811 15.3677 215.149 15.1491C215.488 14.9276 215.925 14.8168 216.46 14.8168C216.94 14.8168 217.36 14.9152 217.721 15.1122C218.081 15.3061 218.361 15.6016 218.561 15.9986C218.761 16.3925 218.861 16.8911 218.861 17.4943V22H217.771V17.5682C217.771 17.0111 217.627 16.5772 217.337 16.2663C217.048 15.9524 216.651 15.7955 216.146 15.7955C215.799 15.7955 215.488 15.8709 215.214 16.0217C214.943 16.1725 214.729 16.3925 214.572 16.6818C214.415 16.9711 214.337 17.322 214.337 17.7344ZM225.69 24.6591V20.9105H225.597C225.517 21.0398 225.403 21.2029 225.256 21.3999C225.108 21.5937 224.897 21.7676 224.623 21.9215C224.349 22.0723 223.985 22.1477 223.529 22.1477C222.938 22.1477 222.417 21.9985 221.964 21.6999C221.512 21.3983 221.158 20.9736 220.902 20.4258C220.647 19.8749 220.519 19.224 220.519 18.473C220.519 17.7282 220.647 17.0819 220.902 16.5341C221.158 15.9863 221.513 15.5631 221.969 15.2646C222.424 14.966 222.951 14.8168 223.548 14.8168C224.009 14.8168 224.374 14.8937 224.642 15.0476C224.913 15.1984 225.119 15.3707 225.26 15.5646C225.405 15.7554 225.517 15.9124 225.597 16.0355H225.727V14.9091H226.779V24.6591H225.69ZM223.677 21.169C224.114 21.169 224.483 21.0552 224.785 20.8274C225.086 20.5966 225.316 20.2781 225.473 19.8718C225.63 19.4625 225.708 18.9901 225.708 18.4545C225.708 17.9252 225.631 17.462 225.477 17.065C225.323 16.6649 225.096 16.354 224.794 16.1325C224.493 15.9078 224.12 15.7955 223.677 15.7955C223.215 15.7955 222.831 15.9139 222.523 16.1509C222.218 16.3848 221.989 16.7034 221.835 17.1065C221.684 17.5066 221.609 17.956 221.609 18.4545C221.609 18.9593 221.686 19.4179 221.84 19.8303C221.997 20.2396 222.227 20.5658 222.532 20.8089C222.84 21.049 223.221 21.169 223.677 21.169ZM233.242 19.1009V14.9091H234.332V22H233.242V20.7997H233.168C233.002 21.1598 232.744 21.466 232.393 21.7184C232.042 21.9677 231.599 22.0923 231.063 22.0923C230.62 22.0923 230.226 21.9954 229.881 21.8015C229.537 21.6045 229.266 21.3091 229.069 20.9151C228.872 20.5181 228.774 20.018 228.774 19.4148V14.9091H229.863V19.3409C229.863 19.858 230.008 20.2704 230.297 20.5781C230.589 20.8859 230.962 21.0398 231.414 21.0398C231.685 21.0398 231.96 20.9705 232.241 20.832C232.524 20.6935 232.761 20.4812 232.951 20.195C233.145 19.9087 233.242 19.544 233.242 19.1009ZM236.327 22V14.9091H237.417V22H236.327ZM236.881 13.7273C236.669 13.7273 236.486 13.6549 236.332 13.5103C236.181 13.3656 236.106 13.1918 236.106 12.9886C236.106 12.7855 236.181 12.6116 236.332 12.467C236.486 12.3223 236.669 12.25 236.881 12.25C237.094 12.25 237.275 12.3223 237.426 12.467C237.58 12.6116 237.657 12.7855 237.657 12.9886C237.657 13.1918 237.58 13.3656 237.426 13.5103C237.275 13.6549 237.094 13.7273 236.881 13.7273ZM239.412 22V14.9091H240.465V15.9801H240.539C240.668 15.6293 240.902 15.3446 241.24 15.1261C241.579 14.9076 241.96 14.7983 242.385 14.7983C242.465 14.7983 242.565 14.7998 242.685 14.8029C242.805 14.806 242.896 14.8106 242.958 14.8168V15.9247C242.921 15.9155 242.836 15.9016 242.704 15.8832C242.574 15.8616 242.438 15.8509 242.293 15.8509C241.948 15.8509 241.64 15.9232 241.37 16.0678C241.102 16.2094 240.889 16.4064 240.733 16.6587C240.579 16.908 240.502 17.1927 240.502 17.5128V22H239.412ZM245.167 24.6591C244.982 24.6591 244.817 24.6437 244.673 24.6129C244.528 24.5852 244.428 24.5575 244.373 24.5298L244.65 23.5696C244.914 23.6373 245.148 23.6619 245.351 23.6435C245.554 23.625 245.734 23.5342 245.891 23.3711C246.051 23.2111 246.198 22.951 246.33 22.5909L246.533 22.0369L243.911 14.9091H245.093L247.05 20.5597H247.124L249.081 14.9091H250.263L247.253 23.0341C247.118 23.4003 246.95 23.7035 246.75 23.9435C246.55 24.1867 246.318 24.3667 246.053 24.4837C245.791 24.6006 245.496 24.6591 245.167 24.6591Z"
                                fill="#1D2939" />
                            <path
                                d="M40.8281 40V39.2969L43.4687 36.4062C43.7786 36.0677 44.0339 35.7734 44.2344 35.5234C44.4349 35.2708 44.5833 35.0339 44.6797 34.8125C44.7786 34.5885 44.8281 34.3542 44.8281 34.1094C44.8281 33.8281 44.7604 33.5846 44.625 33.3789C44.4922 33.1732 44.3099 33.0143 44.0781 32.9023C43.8464 32.7904 43.5859 32.7344 43.2969 32.7344C42.9896 32.7344 42.7214 32.7982 42.4922 32.9258C42.2656 33.0508 42.0898 33.2266 41.9648 33.4531C41.8424 33.6797 41.7813 33.9453 41.7813 34.25H40.8594C40.8594 33.7812 40.9674 33.3698 41.1836 33.0156C41.3997 32.6615 41.694 32.3854 42.0664 32.1875C42.4414 31.9896 42.862 31.8906 43.3281 31.8906C43.7969 31.8906 44.2122 31.9896 44.5742 32.1875C44.9362 32.3854 45.2201 32.6523 45.4258 32.9883C45.6315 33.3242 45.7344 33.6979 45.7344 34.1094C45.7344 34.4036 45.681 34.6914 45.5742 34.9727C45.4701 35.2513 45.2878 35.5625 45.0273 35.9062C44.7695 36.2474 44.4115 36.6641 43.9531 37.1562L42.1563 39.0781V39.1406H45.875V40H40.8281ZM50.1914 40.1094C49.6758 40.1094 49.2161 40.0208 48.8125 39.8437C48.4115 39.6667 48.0924 39.4206 47.8555 39.1055C47.6211 38.7878 47.4935 38.4193 47.4727 38H48.457C48.4779 38.2578 48.5664 38.4805 48.7227 38.668C48.8789 38.8529 49.0833 38.9961 49.3359 39.0977C49.5885 39.1992 49.8685 39.25 50.1758 39.25C50.5195 39.25 50.8242 39.1901 51.0898 39.0703C51.3555 38.9505 51.5638 38.7839 51.7148 38.5703C51.8659 38.3568 51.9414 38.1094 51.9414 37.8281C51.9414 37.5339 51.8685 37.2747 51.7227 37.0508C51.5768 36.8242 51.3633 36.6471 51.082 36.5195C50.8008 36.3919 50.457 36.3281 50.0508 36.3281H49.4102V35.4687H50.0508C50.3685 35.4687 50.6471 35.4115 50.8867 35.2969C51.1289 35.1823 51.3177 35.0208 51.4531 34.8125C51.5911 34.6042 51.6602 34.3594 51.6602 34.0781C51.6602 33.8073 51.6003 33.5716 51.4805 33.3711C51.3607 33.1706 51.1914 33.0143 50.9727 32.9023C50.7565 32.7904 50.5013 32.7344 50.207 32.7344C49.931 32.7344 49.6706 32.7852 49.4258 32.8867C49.1836 32.9857 48.9857 33.1302 48.832 33.3203C48.6784 33.5078 48.5951 33.7344 48.582 34H47.6445C47.6602 33.5807 47.7865 33.2135 48.0234 32.8984C48.2604 32.5807 48.5703 32.3333 48.9531 32.1562C49.3385 31.9792 49.7617 31.8906 50.2227 31.8906C50.7174 31.8906 51.1419 31.9909 51.4961 32.1914C51.8503 32.3893 52.1224 32.651 52.3125 32.9766C52.5026 33.3021 52.5977 33.6536 52.5977 34.0313C52.5977 34.4818 52.4792 34.8659 52.2422 35.1836C52.0078 35.5013 51.6888 35.7214 51.2852 35.8438V35.9062C51.7904 35.9896 52.1849 36.2044 52.4688 36.5508C52.7526 36.8945 52.8945 37.3203 52.8945 37.8281C52.8945 38.263 52.776 38.6536 52.5391 39C52.3047 39.3437 51.9844 39.6146 51.5781 39.8125C51.1719 40.0104 50.7096 40.1094 50.1914 40.1094ZM57.9453 35.5703V36.4297H54.4453V35.5703H57.9453ZM59.1758 40V39.2969L61.8164 36.4062C62.1263 36.0677 62.3815 35.7734 62.582 35.5234C62.7826 35.2708 62.931 35.0339 63.0273 34.8125C63.1263 34.5885 63.1758 34.3542 63.1758 34.1094C63.1758 33.8281 63.1081 33.5846 62.9727 33.3789C62.8398 33.1732 62.6576 33.0143 62.4258 32.9023C62.194 32.7904 61.9336 32.7344 61.6445 32.7344C61.3372 32.7344 61.069 32.7982 60.8398 32.9258C60.6133 33.0508 60.4375 33.2266 60.3125 33.4531C60.1901 33.6797 60.1289 33.9453 60.1289 34.25H59.207C59.207 33.7812 59.3151 33.3698 59.5313 33.0156C59.7474 32.6615 60.0417 32.3854 60.4141 32.1875C60.7891 31.9896 61.2096 31.8906 61.6758 31.8906C62.1445 31.8906 62.5599 31.9896 62.9219 32.1875C63.2839 32.3854 63.5677 32.6523 63.7734 32.9883C63.9792 33.3242 64.082 33.6979 64.082 34.1094C64.082 34.4036 64.0286 34.6914 63.9219 34.9727C63.8177 35.2513 63.6354 35.5625 63.375 35.9062C63.1172 36.2474 62.7591 36.6641 62.3008 37.1562L60.5039 39.0781V39.1406H64.2227V40H59.1758ZM69.2891 35.5703V36.4297H65.7891V35.5703H69.2891ZM70.5195 40V39.2969L73.1602 36.4062C73.4701 36.0677 73.7253 35.7734 73.9258 35.5234C74.1263 35.2708 74.2747 35.0339 74.3711 34.8125C74.4701 34.5885 74.5195 34.3542 74.5195 34.1094C74.5195 33.8281 74.4518 33.5846 74.3164 33.3789C74.1836 33.1732 74.0013 33.0143 73.7695 32.9023C73.5378 32.7904 73.2773 32.7344 72.9883 32.7344C72.681 32.7344 72.4128 32.7982 72.1836 32.9258C71.957 33.0508 71.7813 33.2266 71.6563 33.4531C71.5339 33.6797 71.4727 33.9453 71.4727 34.25H70.5508C70.5508 33.7812 70.6589 33.3698 70.875 33.0156C71.0911 32.6615 71.3854 32.3854 71.7578 32.1875C72.1328 31.9896 72.5534 31.8906 73.0195 31.8906C73.4883 31.8906 73.9036 31.9896 74.2656 32.1875C74.6276 32.3854 74.9115 32.6523 75.1172 32.9883C75.3229 33.3242 75.4258 33.6979 75.4258 34.1094C75.4258 34.4036 75.3724 34.6914 75.2656 34.9727C75.1615 35.2513 74.9792 35.5625 74.7188 35.9062C74.4609 36.2474 74.1029 36.6641 73.6445 37.1562L71.8477 39.0781V39.1406H75.5664V40H70.5195ZM79.7891 40.1094C79.2005 40.1094 78.6992 39.9492 78.2852 39.6289C77.8711 39.306 77.5547 38.8385 77.3359 38.2266C77.1172 37.612 77.0078 36.8698 77.0078 36C77.0078 35.1354 77.1172 34.3971 77.3359 33.7852C77.5573 33.1706 77.875 32.7018 78.2891 32.3789C78.7057 32.0534 79.2057 31.8906 79.7891 31.8906C80.3724 31.8906 80.8711 32.0534 81.2852 32.3789C81.7018 32.7018 82.0195 33.1706 82.2383 33.7852C82.4596 34.3971 82.5703 35.1354 82.5703 36C82.5703 36.8698 82.4609 37.612 82.2422 38.2266C82.0234 38.8385 81.707 39.306 81.293 39.6289C80.8789 39.9492 80.3776 40.1094 79.7891 40.1094ZM79.7891 39.25C80.3724 39.25 80.8255 38.9687 81.1484 38.4062C81.4714 37.8437 81.6328 37.0417 81.6328 36C81.6328 35.3073 81.5586 34.7174 81.4102 34.2305C81.2643 33.7435 81.0534 33.3724 80.7773 33.1172C80.5039 32.862 80.1745 32.7344 79.7891 32.7344C79.2109 32.7344 78.7591 33.0195 78.4336 33.5898C78.1081 34.1576 77.9453 34.9609 77.9453 36C77.9453 36.6927 78.0182 37.2812 78.1641 37.7656C78.3099 38.25 78.5195 38.6185 78.793 38.8711C79.069 39.1237 79.401 39.25 79.7891 39.25ZM84.0547 40V39.2969L86.6953 36.4062C87.0052 36.0677 87.2604 35.7734 87.4609 35.5234C87.6615 35.2708 87.8099 35.0339 87.9063 34.8125C88.0052 34.5885 88.0547 34.3542 88.0547 34.1094C88.0547 33.8281 87.987 33.5846 87.8516 33.3789C87.7188 33.1732 87.5365 33.0143 87.3047 32.9023C87.0729 32.7904 86.8125 32.7344 86.5234 32.7344C86.2161 32.7344 85.9479 32.7982 85.7188 32.9258C85.4922 33.0508 85.3164 33.2266 85.1914 33.4531C85.069 33.6797 85.0078 33.9453 85.0078 34.25H84.0859C84.0859 33.7812 84.194 33.3698 84.4102 33.0156C84.6263 32.6615 84.9206 32.3854 85.293 32.1875C85.668 31.9896 86.0885 31.8906 86.5547 31.8906C87.0234 31.8906 87.4388 31.9896 87.8008 32.1875C88.1628 32.3854 88.4466 32.6523 88.6523 32.9883C88.8581 33.3242 88.9609 33.6979 88.9609 34.1094C88.9609 34.4036 88.9076 34.6914 88.8008 34.9727C88.6966 35.2513 88.5143 35.5625 88.2539 35.9062C87.9961 36.2474 87.638 36.6641 87.1797 37.1562L85.3828 39.0781V39.1406H89.1016V40H84.0547ZM90.7148 40V39.2969L93.3555 36.4062C93.6654 36.0677 93.9206 35.7734 94.1211 35.5234C94.3216 35.2708 94.4701 35.0339 94.5664 34.8125C94.6654 34.5885 94.7148 34.3542 94.7148 34.1094C94.7148 33.8281 94.6471 33.5846 94.5117 33.3789C94.3789 33.1732 94.1966 33.0143 93.9648 32.9023C93.7331 32.7904 93.4727 32.7344 93.1836 32.7344C92.8763 32.7344 92.6081 32.7982 92.3789 32.9258C92.1523 33.0508 91.9766 33.2266 91.8516 33.4531C91.7292 33.6797 91.668 33.9453 91.668 34.25H90.7461C90.7461 33.7812 90.8542 33.3698 91.0703 33.0156C91.2865 32.6615 91.5807 32.3854 91.9531 32.1875C92.3281 31.9896 92.7487 31.8906 93.2148 31.8906C93.6836 31.8906 94.099 31.9896 94.4609 32.1875C94.8229 32.3854 95.1068 32.6523 95.3125 32.9883C95.5182 33.3242 95.6211 33.6979 95.6211 34.1094C95.6211 34.4036 95.5677 34.6914 95.4609 34.9727C95.3568 35.2513 95.1745 35.5625 94.9141 35.9062C94.6562 36.2474 94.2982 36.6641 93.8398 37.1562L92.043 39.0781V39.1406H95.7617V40H90.7148ZM102.734 37.7187C102.419 37.7187 102.132 37.6419 101.871 37.4883C101.611 37.332 101.402 37.1237 101.246 36.8633C101.092 36.6029 101.016 36.3151 101.016 36C101.016 35.6823 101.092 35.3945 101.246 35.1367C101.402 34.8763 101.611 34.6693 101.871 34.5156C102.132 34.3594 102.419 34.2812 102.734 34.2812C103.052 34.2812 103.34 34.3594 103.598 34.5156C103.858 34.6693 104.065 34.8763 104.219 35.1367C104.375 35.3945 104.453 35.6823 104.453 36C104.453 36.3151 104.375 36.6029 104.219 36.8633C104.065 37.1237 103.858 37.332 103.598 37.4883C103.34 37.6419 103.052 37.7187 102.734 37.7187ZM112.562 32V40H111.594V33.0156H111.547L109.594 34.3125V33.3281L111.594 32H112.562ZM114.676 38.3594V37.5625L118.191 32H118.77V33.2344H118.379L115.723 37.4375V37.5H120.457V38.3594H114.676ZM118.441 40V38.1172V37.7461V32H119.363V40H118.441ZM122.608 38.9766C122.416 38.9766 122.25 38.9076 122.112 38.7695C121.974 38.6315 121.905 38.4661 121.905 38.2734C121.905 38.0807 121.974 37.9154 122.112 37.7773C122.25 37.6393 122.416 37.5703 122.608 37.5703C122.801 37.5703 122.966 37.6393 123.104 37.7773C123.243 37.9154 123.312 38.0807 123.312 38.2734C123.312 38.401 123.279 38.5182 123.214 38.625C123.151 38.7318 123.067 38.8177 122.96 38.8828C122.856 38.9453 122.739 38.9766 122.608 38.9766ZM122.608 34.9297C122.416 34.9297 122.25 34.8607 122.112 34.7227C121.974 34.5846 121.905 34.4193 121.905 34.2266C121.905 34.0339 121.974 33.8685 122.112 33.7305C122.25 33.5924 122.416 33.5234 122.608 33.5234C122.801 33.5234 122.966 33.5924 123.104 33.7305C123.243 33.8685 123.312 34.0339 123.312 34.2266C123.312 34.3542 123.279 34.4714 123.214 34.5781C123.151 34.6849 123.067 34.7708 122.96 34.8359C122.856 34.8984 122.739 34.9297 122.608 34.9297ZM124.95 40V39.2969L127.591 36.4062C127.901 36.0677 128.156 35.7734 128.356 35.5234C128.557 35.2708 128.705 35.0339 128.802 34.8125C128.901 34.5885 128.95 34.3542 128.95 34.1094C128.95 33.8281 128.882 33.5846 128.747 33.3789C128.614 33.1732 128.432 33.0143 128.2 32.9023C127.968 32.7904 127.708 32.7344 127.419 32.7344C127.112 32.7344 126.843 32.7982 126.614 32.9258C126.388 33.0508 126.212 33.2266 126.087 33.4531C125.965 33.6797 125.903 33.9453 125.903 34.25H124.981C124.981 33.7812 125.09 33.3698 125.306 33.0156C125.522 32.6615 125.816 32.3854 126.188 32.1875C126.563 31.9896 126.984 31.8906 127.45 31.8906C127.919 31.8906 128.334 31.9896 128.696 32.1875C129.058 32.3854 129.342 32.6523 129.548 32.9883C129.754 33.3242 129.856 33.6979 129.856 34.1094C129.856 34.4036 129.803 34.6914 129.696 34.9727C129.592 35.2513 129.41 35.5625 129.149 35.9062C128.892 36.2474 128.534 36.6641 128.075 37.1562L126.278 39.0781V39.1406H129.997V40H124.95ZM131.61 40V39.2969L134.251 36.4062C134.561 36.0677 134.816 35.7734 135.017 35.5234C135.217 35.2708 135.366 35.0339 135.462 34.8125C135.561 34.5885 135.61 34.3542 135.61 34.1094C135.61 33.8281 135.543 33.5846 135.407 33.3789C135.274 33.1732 135.092 33.0143 134.86 32.9023C134.629 32.7904 134.368 32.7344 134.079 32.7344C133.772 32.7344 133.504 32.7982 133.274 32.9258C133.048 33.0508 132.872 33.2266 132.747 33.4531C132.625 33.6797 132.563 33.9453 132.563 34.25H131.642C131.642 33.7812 131.75 33.3698 131.966 33.0156C132.182 32.6615 132.476 32.3854 132.849 32.1875C133.224 31.9896 133.644 31.8906 134.11 31.8906C134.579 31.8906 134.994 31.9896 135.356 32.1875C135.718 32.3854 136.002 32.6523 136.208 32.9883C136.414 33.3242 136.517 33.6979 136.517 34.1094C136.517 34.4036 136.463 34.6914 136.356 34.9727C136.252 35.2513 136.07 35.5625 135.81 35.9062C135.552 36.2474 135.194 36.6641 134.735 37.1562L132.938 39.0781V39.1406H136.657V40H131.61Z"
                                fill="#667085" />
                            <rect x="32.5" y="0.5" width="383" height="51" rx="3.5"
                                stroke="#E4E7EC" />
                        </svg>
                        <svg width="100%" height="52" viewBox="0 0 416 52" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <rect x="0.5" y="18.5" width="15" height="15" rx="7.5"
                                fill="#F9FAFB" />
                            <rect x="0.5" y="18.5" width="15" height="15" rx="7.5"
                                stroke="#D0D5DD" />
                            <rect width="1" height="16" transform="matrix(4.37114e-08 1 1 -4.37114e-08 16 25.5)"
                                fill="#D0D5DD" />
                            <rect x="32.5" y="0.5" width="383" height="51" rx="3.5"
                                fill="#F9FAFB" />
                            <path
                                d="M44.7642 12.5455H45.9091V19.304C45.9091 19.9072 45.7983 20.4196 45.5767 20.8413C45.3551 21.2629 45.0427 21.583 44.6396 21.8015C44.2364 22.02 43.7609 22.1293 43.2131 22.1293C42.696 22.1293 42.2359 22.0354 41.8327 21.8477C41.4296 21.6568 41.1126 21.386 40.8817 21.0352C40.6509 20.6843 40.5355 20.2673 40.5355 19.7841H41.6619C41.6619 20.0518 41.7281 20.2857 41.8604 20.4858C41.9959 20.6828 42.1805 20.8366 42.4144 20.9474C42.6483 21.0582 42.9145 21.1136 43.2131 21.1136C43.5424 21.1136 43.8224 21.0444 44.0533 20.9059C44.2841 20.7674 44.4595 20.5643 44.5795 20.2965C44.7027 20.0257 44.7642 19.6948 44.7642 19.304V12.5455ZM50.1424 22.1662C49.6931 22.1662 49.2853 22.0816 48.919 21.9123C48.5528 21.7399 48.262 21.4922 48.0465 21.169C47.8311 20.8428 47.7234 20.4489 47.7234 19.9872C47.7234 19.581 47.8034 19.2517 47.9634 18.9993C48.1235 18.7438 48.3374 18.5438 48.6051 18.3991C48.8729 18.2545 49.1683 18.1468 49.4915 18.076C49.8177 18.0021 50.1455 17.9437 50.4748 17.9006C50.9057 17.8452 51.255 17.8036 51.5227 17.7759C51.7936 17.7451 51.9905 17.6944 52.1136 17.6236C52.2398 17.5528 52.3029 17.4297 52.3029 17.2543V17.2173C52.3029 16.7618 52.1783 16.4079 51.929 16.1555C51.6828 15.9032 51.3088 15.777 50.8072 15.777C50.2871 15.777 49.8793 15.8909 49.5838 16.1186C49.2884 16.3464 49.0806 16.5895 48.9606 16.848L47.9265 16.4787C48.1112 16.0478 48.3574 15.7124 48.6651 15.4723C48.976 15.2292 49.3145 15.0599 49.6808 14.9645C50.0501 14.866 50.4132 14.8168 50.7702 14.8168C50.998 14.8168 51.2596 14.8445 51.555 14.8999C51.8536 14.9522 52.1413 15.0614 52.4183 15.2276C52.6984 15.3938 52.9308 15.6446 53.1154 15.9801C53.3001 16.3156 53.3924 16.7649 53.3924 17.3281V22H52.3029V21.0398H52.2475C52.1737 21.1937 52.0505 21.3583 51.8782 21.5337C51.7058 21.7092 51.4766 21.8584 51.1903 21.9815C50.9041 22.1046 50.5548 22.1662 50.1424 22.1662ZM50.3086 21.1875C50.7395 21.1875 51.1026 21.1029 51.3981 20.9336C51.6966 20.7643 51.9213 20.5458 52.0721 20.2781C52.226 20.0103 52.3029 19.7287 52.3029 19.4332V18.4361C52.2567 18.4915 52.1552 18.5423 51.9982 18.5884C51.8443 18.6315 51.6658 18.67 51.4627 18.7038C51.2627 18.7346 51.0672 18.7623 50.8764 18.7869C50.6887 18.8085 50.5363 18.8269 50.4194 18.8423C50.1362 18.8793 49.8716 18.9393 49.6254 19.0224C49.3822 19.1024 49.1853 19.224 49.0344 19.3871C48.8867 19.5471 48.8129 19.7656 48.8129 20.0426C48.8129 20.4212 48.9529 20.7074 49.233 20.9013C49.5161 21.0921 49.8746 21.1875 50.3086 21.1875ZM56.4704 17.7344V22H55.3809V14.9091H56.4335V16.017H56.5258C56.692 15.657 56.9444 15.3677 57.2829 15.1491C57.6215 14.9276 58.0585 14.8168 58.594 14.8168C59.0741 14.8168 59.4942 14.9152 59.8543 15.1122C60.2144 15.3061 60.4945 15.6016 60.6945 15.9986C60.8946 16.3925 60.9946 16.8911 60.9946 17.4943V22H59.9051V17.5682C59.9051 17.0111 59.7604 16.5772 59.4711 16.2663C59.1818 15.9524 58.7848 15.7955 58.2801 15.7955C57.9323 15.7955 57.6215 15.8709 57.3476 16.0217C57.0767 16.1725 56.8628 16.3925 56.7059 16.6818C56.5489 16.9711 56.4704 17.322 56.4704 17.7344ZM65.9585 22.1477C65.2752 22.1477 64.6858 21.9969 64.1903 21.6953C63.6979 21.3906 63.3178 20.9659 63.0501 20.4212C62.7854 19.8733 62.6531 19.2363 62.6531 18.5099C62.6531 17.7836 62.7854 17.1435 63.0501 16.5895C63.3178 16.0324 63.6902 15.5985 64.1673 15.2876C64.6474 14.9737 65.2075 14.8168 65.8477 14.8168C66.217 14.8168 66.5817 14.8783 66.9418 15.0014C67.3018 15.1245 67.6296 15.3246 67.9251 15.6016C68.2205 15.8755 68.456 16.2386 68.6314 16.6911C68.8068 17.1435 68.8945 17.7005 68.8945 18.3622V18.8239H63.4286V17.8821H67.7866C67.7866 17.482 67.7066 17.125 67.5465 16.8111C67.3896 16.4972 67.1649 16.2494 66.8725 16.0678C66.5832 15.8862 66.2416 15.7955 65.8477 15.7955C65.4137 15.7955 65.0382 15.9032 64.7212 16.1186C64.4073 16.331 64.1657 16.608 63.9964 16.9496C63.8272 17.2912 63.7425 17.6574 63.7425 18.0483V18.6761C63.7425 19.2116 63.8349 19.6656 64.0195 20.038C64.2073 20.4073 64.4673 20.6889 64.7997 20.8828C65.1321 21.0736 65.5183 21.169 65.9585 21.169C66.2447 21.169 66.5032 21.129 66.734 21.049C66.9679 20.9659 67.1695 20.8428 67.3388 20.6797C67.508 20.5135 67.6388 20.3073 67.7312 20.0611L68.7837 20.3565C68.6729 20.7135 68.4867 21.0275 68.2251 21.2983C67.9635 21.5661 67.6404 21.7753 67.2557 21.9261C66.871 22.0739 66.4386 22.1477 65.9585 22.1477ZM81.9638 15.5H80.8189C80.7512 15.1707 80.6327 14.8814 80.4634 14.6321C80.2972 14.3828 80.0941 14.1735 79.854 14.0043C79.6171 13.8319 79.3539 13.7027 79.0646 13.6165C78.7753 13.5303 78.4737 13.4872 78.1598 13.4872C77.5874 13.4872 77.0688 13.6319 76.604 13.9212C76.1424 14.2105 75.7746 14.6367 75.5007 15.1999C75.2299 15.7631 75.0945 16.4541 75.0945 17.2727C75.0945 18.0914 75.2299 18.7823 75.5007 19.3455C75.7746 19.9087 76.1424 20.335 76.604 20.6243C77.0688 20.9136 77.5874 21.0582 78.1598 21.0582C78.4737 21.0582 78.7753 21.0152 79.0646 20.929C79.3539 20.8428 79.6171 20.7151 79.854 20.5458C80.0941 20.3735 80.2972 20.1626 80.4634 19.9134C80.6327 19.661 80.7512 19.3717 80.8189 19.0455H81.9638C81.8776 19.5286 81.7206 19.9611 81.4929 20.3427C81.2652 20.7243 80.982 21.049 80.6435 21.3168C80.3049 21.5814 79.9248 21.783 79.5032 21.9215C79.0846 22.06 78.6368 22.1293 78.1598 22.1293C77.3535 22.1293 76.6364 21.9323 76.0085 21.5384C75.3807 21.1444 74.8867 20.5843 74.5266 19.858C74.1665 19.1316 73.9865 18.2699 73.9865 17.2727C73.9865 16.2756 74.1665 15.4138 74.5266 14.6875C74.8867 13.9612 75.3807 13.401 76.0085 13.0071C76.6364 12.6132 77.3535 12.4162 78.1598 12.4162C78.6368 12.4162 79.0846 12.4854 79.5032 12.6239C79.9248 12.7624 80.3049 12.9656 80.6435 13.2333C80.982 13.498 81.2652 13.8211 81.4929 14.2028C81.7206 14.5813 81.8776 15.0137 81.9638 15.5ZM86.5468 22.1477C85.9066 22.1477 85.345 21.9954 84.8618 21.6907C84.3817 21.386 84.0062 20.9598 83.7354 20.4119C83.4676 19.8641 83.3337 19.224 83.3337 18.4915C83.3337 17.7528 83.4676 17.1081 83.7354 16.5572C84.0062 16.0063 84.3817 15.5785 84.8618 15.2738C85.345 14.9691 85.9066 14.8168 86.5468 14.8168C87.1869 14.8168 87.7471 14.9691 88.2272 15.2738C88.7104 15.5785 89.0858 16.0063 89.3536 16.5572C89.6244 17.1081 89.7599 17.7528 89.7599 18.4915C89.7599 19.224 89.6244 19.8641 89.3536 20.4119C89.0858 20.9598 88.7104 21.386 88.2272 21.6907C87.7471 21.9954 87.1869 22.1477 86.5468 22.1477ZM86.5468 21.169C87.0331 21.169 87.4331 21.0444 87.7471 20.7951C88.061 20.5458 88.2934 20.218 88.4442 19.8118C88.595 19.4055 88.6704 18.9654 88.6704 18.4915C88.6704 18.0175 88.595 17.5759 88.4442 17.1665C88.2934 16.7572 88.061 16.4264 87.7471 16.174C87.4331 15.9216 87.0331 15.7955 86.5468 15.7955C86.0605 15.7955 85.6604 15.9216 85.3465 16.174C85.0326 16.4264 84.8002 16.7572 84.6494 17.1665C84.4986 17.5759 84.4232 18.0175 84.4232 18.4915C84.4232 18.9654 84.4986 19.4055 84.6494 19.8118C84.8002 20.218 85.0326 20.5458 85.3465 20.7951C85.6604 21.0444 86.0605 21.169 86.5468 21.169ZM94.3036 22.1477C93.6635 22.1477 93.1018 21.9954 92.6186 21.6907C92.1385 21.386 91.763 20.9598 91.4922 20.4119C91.2244 19.8641 91.0906 19.224 91.0906 18.4915C91.0906 17.7528 91.2244 17.1081 91.4922 16.5572C91.763 16.0063 92.1385 15.5785 92.6186 15.2738C93.1018 14.9691 93.6635 14.8168 94.3036 14.8168C94.9438 14.8168 95.5039 14.9691 95.984 15.2738C96.4672 15.5785 96.8427 16.0063 97.1104 16.5572C97.3813 17.1081 97.5167 17.7528 97.5167 18.4915C97.5167 19.224 97.3813 19.8641 97.1104 20.4119C96.8427 20.9598 96.4672 21.386 95.984 21.6907C95.5039 21.9954 94.9438 22.1477 94.3036 22.1477ZM94.3036 21.169C94.7899 21.169 95.19 21.0444 95.5039 20.7951C95.8178 20.5458 96.0502 20.218 96.201 19.8118C96.3518 19.4055 96.4272 18.9654 96.4272 18.4915C96.4272 18.0175 96.3518 17.5759 96.201 17.1665C96.0502 16.7572 95.8178 16.4264 95.5039 16.174C95.19 15.9216 94.7899 15.7955 94.3036 15.7955C93.8174 15.7955 93.4173 15.9216 93.1033 16.174C92.7894 16.4264 92.5571 16.7572 92.4062 17.1665C92.2554 17.5759 92.18 18.0175 92.18 18.4915C92.18 18.9654 92.2554 19.4055 92.4062 19.8118C92.5571 20.218 92.7894 20.5458 93.1033 20.7951C93.4173 21.0444 93.8174 21.169 94.3036 21.169ZM99.1798 24.6591V14.9091H100.232V16.0355H100.362C100.442 15.9124 100.552 15.7554 100.694 15.5646C100.839 15.3707 101.045 15.1984 101.313 15.0476C101.583 14.8937 101.95 14.8168 102.411 14.8168C103.008 14.8168 103.535 14.966 103.99 15.2646C104.446 15.5631 104.801 15.9863 105.057 16.5341C105.312 17.0819 105.44 17.7282 105.44 18.473C105.44 19.224 105.312 19.8749 105.057 20.4258C104.801 20.9736 104.447 21.3983 103.995 21.6999C103.542 21.9985 103.021 22.1477 102.43 22.1477C101.974 22.1477 101.61 22.0723 101.336 21.9215C101.062 21.7676 100.851 21.5937 100.703 21.3999C100.555 21.2029 100.442 21.0398 100.362 20.9105H100.269V24.6591H99.1798ZM100.251 18.4545C100.251 18.9901 100.329 19.4625 100.486 19.8718C100.643 20.2781 100.872 20.5966 101.174 20.8274C101.476 21.0552 101.845 21.169 102.282 21.169C102.738 21.169 103.118 21.049 103.422 20.8089C103.73 20.5658 103.961 20.2396 104.115 19.8303C104.272 19.4179 104.35 18.9593 104.35 18.4545C104.35 17.956 104.273 17.5066 104.119 17.1065C103.969 16.7034 103.739 16.3848 103.432 16.1509C103.127 15.9139 102.744 15.7955 102.282 15.7955C101.839 15.7955 101.466 15.9078 101.165 16.1325C100.863 16.354 100.636 16.6649 100.482 17.065C100.328 17.462 100.251 17.9252 100.251 18.4545ZM110.075 22.1477C109.391 22.1477 108.802 21.9969 108.307 21.6953C107.814 21.3906 107.434 20.9659 107.166 20.4212C106.902 19.8733 106.769 19.2363 106.769 18.5099C106.769 17.7836 106.902 17.1435 107.166 16.5895C107.434 16.0324 107.806 15.5985 108.283 15.2876C108.764 14.9737 109.324 14.8168 109.964 14.8168C110.333 14.8168 110.698 14.8783 111.058 15.0014C111.418 15.1245 111.746 15.3246 112.041 15.6016C112.337 15.8755 112.572 16.2386 112.748 16.6911C112.923 17.1435 113.011 17.7005 113.011 18.3622V18.8239H107.545V17.8821H111.903C111.903 17.482 111.823 17.125 111.663 16.8111C111.506 16.4972 111.281 16.2494 110.989 16.0678C110.699 15.8862 110.358 15.7955 109.964 15.7955C109.53 15.7955 109.154 15.9032 108.837 16.1186C108.524 16.331 108.282 16.608 108.113 16.9496C107.943 17.2912 107.859 17.6574 107.859 18.0483V18.6761C107.859 19.2116 107.951 19.6656 108.136 20.038C108.323 20.4073 108.584 20.6889 108.916 20.8828C109.248 21.0736 109.635 21.169 110.075 21.169C110.361 21.169 110.619 21.129 110.85 21.049C111.084 20.9659 111.286 20.8428 111.455 20.6797C111.624 20.5135 111.755 20.3073 111.847 20.0611L112.9 20.3565C112.789 20.7135 112.603 21.0275 112.341 21.2983C112.08 21.5661 111.757 21.7753 111.372 21.9261C110.987 22.0739 110.555 22.1477 110.075 22.1477ZM114.668 22V14.9091H115.721V15.9801H115.794C115.924 15.6293 116.158 15.3446 116.496 15.1261C116.835 14.9076 117.216 14.7983 117.641 14.7983C117.721 14.7983 117.821 14.7998 117.941 14.8029C118.061 14.806 118.152 14.8106 118.214 14.8168V15.9247C118.177 15.9155 118.092 15.9016 117.96 15.8832C117.83 15.8616 117.693 15.8509 117.549 15.8509C117.204 15.8509 116.896 15.9232 116.625 16.0678C116.358 16.2094 116.145 16.4064 115.988 16.6587C115.834 16.908 115.758 17.1927 115.758 17.5128V22H114.668Z"
                                fill="#0086C9" />
                            <path
                                d="M133.17 12.5455H134.315V18.8054C134.315 19.4517 134.162 20.0288 133.858 20.5366C133.556 21.0413 133.13 21.4399 132.579 21.7322C132.028 22.0215 131.382 22.1662 130.64 22.1662C129.898 22.1662 129.252 22.0215 128.701 21.7322C128.15 21.4399 127.722 21.0413 127.418 20.5366C127.116 20.0288 126.965 19.4517 126.965 18.8054V12.5455H128.11V18.7131C128.11 19.1747 128.212 19.5856 128.415 19.9457C128.618 20.3027 128.907 20.5843 129.283 20.7905C129.661 20.9936 130.114 21.0952 130.64 21.0952C131.166 21.0952 131.619 20.9936 131.997 20.7905C132.376 20.5843 132.665 20.3027 132.865 19.9457C133.068 19.5856 133.17 19.1747 133.17 18.7131V12.5455ZM136.453 24.6591V14.9091H137.506V16.0355H137.635C137.715 15.9124 137.826 15.7554 137.967 15.5646C138.112 15.3707 138.318 15.1984 138.586 15.0476C138.857 14.8937 139.223 14.8168 139.685 14.8168C140.282 14.8168 140.808 14.966 141.264 15.2646C141.719 15.5631 142.075 15.9863 142.33 16.5341C142.585 17.0819 142.713 17.7282 142.713 18.473C142.713 19.224 142.585 19.8749 142.33 20.4258C142.075 20.9736 141.721 21.3983 141.268 21.6999C140.816 21.9985 140.294 22.1477 139.703 22.1477C139.248 22.1477 138.883 22.0723 138.609 21.9215C138.335 21.7676 138.124 21.5937 137.977 21.3999C137.829 21.2029 137.715 21.0398 137.635 20.9105H137.543V24.6591H136.453ZM137.524 18.4545C137.524 18.9901 137.603 19.4625 137.76 19.8718C137.917 20.2781 138.146 20.5966 138.448 20.8274C138.749 21.0552 139.118 21.169 139.555 21.169C140.011 21.169 140.391 21.049 140.696 20.8089C141.004 20.5658 141.234 20.2396 141.388 19.8303C141.545 19.4179 141.624 18.9593 141.624 18.4545C141.624 17.956 141.547 17.5066 141.393 17.1065C141.242 16.7034 141.013 16.3848 140.705 16.1509C140.4 15.9139 140.017 15.7955 139.555 15.7955C139.112 15.7955 138.74 15.9078 138.438 16.1325C138.137 16.354 137.909 16.6649 137.755 17.065C137.601 17.462 137.524 17.9252 137.524 18.4545ZM147.053 22.1477C146.462 22.1477 145.94 21.9985 145.488 21.6999C145.035 21.3983 144.681 20.9736 144.426 20.4258C144.17 19.8749 144.043 19.224 144.043 18.473C144.043 17.7282 144.17 17.0819 144.426 16.5341C144.681 15.9863 145.037 15.5631 145.492 15.2646C145.948 14.966 146.474 14.8168 147.071 14.8168C147.533 14.8168 147.897 14.8937 148.165 15.0476C148.436 15.1984 148.642 15.3707 148.784 15.5646C148.928 15.7554 149.041 15.9124 149.121 16.0355H149.213V12.5455H150.303V22H149.25V20.9105H149.121C149.041 21.0398 148.927 21.2029 148.779 21.3999C148.631 21.5937 148.421 21.7676 148.147 21.9215C147.873 22.0723 147.508 22.1477 147.053 22.1477ZM147.2 21.169C147.637 21.169 148.007 21.0552 148.308 20.8274C148.61 20.5966 148.839 20.2781 148.996 19.8718C149.153 19.4625 149.232 18.9901 149.232 18.4545C149.232 17.9252 149.155 17.462 149.001 17.065C148.847 16.6649 148.619 16.354 148.318 16.1325C148.016 15.9078 147.644 15.7955 147.2 15.7955C146.739 15.7955 146.354 15.9139 146.046 16.1509C145.742 16.3848 145.512 16.7034 145.358 17.1065C145.208 17.5066 145.132 17.956 145.132 18.4545C145.132 18.9593 145.209 19.4179 145.363 19.8303C145.52 20.2396 145.751 20.5658 146.055 20.8089C146.363 21.049 146.745 21.169 147.2 21.169ZM154.536 22.1662C154.087 22.1662 153.679 22.0816 153.313 21.9123C152.946 21.7399 152.656 21.4922 152.44 21.169C152.225 20.8428 152.117 20.4489 152.117 19.9872C152.117 19.581 152.197 19.2517 152.357 18.9993C152.517 18.7438 152.731 18.5438 152.999 18.3991C153.266 18.2545 153.562 18.1468 153.885 18.076C154.211 18.0021 154.539 17.9437 154.868 17.9006C155.299 17.8452 155.649 17.8036 155.916 17.7759C156.187 17.7451 156.384 17.6944 156.507 17.6236C156.633 17.5528 156.696 17.4297 156.696 17.2543V17.2173C156.696 16.7618 156.572 16.4079 156.323 16.1555C156.076 15.9032 155.702 15.777 155.201 15.777C154.681 15.777 154.273 15.8909 153.977 16.1186C153.682 16.3464 153.474 16.5895 153.354 16.848L152.32 16.4787C152.505 16.0478 152.751 15.7124 153.059 15.4723C153.37 15.2292 153.708 15.0599 154.074 14.9645C154.444 14.866 154.807 14.8168 155.164 14.8168C155.392 14.8168 155.653 14.8445 155.949 14.8999C156.247 14.9522 156.535 15.0614 156.812 15.2276C157.092 15.3938 157.324 15.6446 157.509 15.9801C157.694 16.3156 157.786 16.7649 157.786 17.3281V22H156.696V21.0398H156.641C156.567 21.1937 156.444 21.3583 156.272 21.5337C156.099 21.7092 155.87 21.8584 155.584 21.9815C155.298 22.1046 154.948 22.1662 154.536 22.1662ZM154.702 21.1875C155.133 21.1875 155.496 21.1029 155.792 20.9336C156.09 20.7643 156.315 20.5458 156.466 20.2781C156.62 20.0103 156.696 19.7287 156.696 19.4332V18.4361C156.65 18.4915 156.549 18.5423 156.392 18.5884C156.238 18.6315 156.059 18.67 155.856 18.7038C155.656 18.7346 155.461 18.7623 155.27 18.7869C155.082 18.8085 154.93 18.8269 154.813 18.8423C154.53 18.8793 154.265 18.9393 154.019 19.0224C153.776 19.1024 153.579 19.224 153.428 19.3871C153.28 19.5471 153.206 19.7656 153.206 20.0426C153.206 20.4212 153.346 20.7074 153.627 20.9013C153.91 21.0921 154.268 21.1875 154.702 21.1875ZM162.858 14.9091V15.8324H159.184V14.9091H162.858ZM160.255 13.2102H161.344V19.9688C161.344 20.2765 161.389 20.5073 161.478 20.6612C161.57 20.812 161.687 20.9136 161.829 20.9659C161.973 21.0152 162.126 21.0398 162.286 21.0398C162.406 21.0398 162.504 21.0336 162.581 21.0213C162.658 21.0059 162.72 20.9936 162.766 20.9844L162.988 21.9631C162.914 21.9908 162.811 22.0185 162.678 22.0462C162.546 22.0769 162.378 22.0923 162.175 22.0923C161.867 22.0923 161.566 22.0262 161.27 21.8938C160.978 21.7615 160.735 21.5599 160.541 21.2891C160.35 21.0182 160.255 20.6766 160.255 20.2642V13.2102ZM167.394 22.1477C166.711 22.1477 166.121 21.9969 165.626 21.6953C165.133 21.3906 164.753 20.9659 164.486 20.4212C164.221 19.8733 164.089 19.2363 164.089 18.5099C164.089 17.7836 164.221 17.1435 164.486 16.5895C164.753 16.0324 165.126 15.5985 165.603 15.2876C166.083 14.9737 166.643 14.8168 167.283 14.8168C167.653 14.8168 168.017 14.8783 168.377 15.0014C168.737 15.1245 169.065 15.3246 169.361 15.6016C169.656 15.8755 169.892 16.2386 170.067 16.6911C170.242 17.1435 170.33 17.7005 170.33 18.3622V18.8239H164.864V17.8821H169.222C169.222 17.482 169.142 17.125 168.982 16.8111C168.825 16.4972 168.6 16.2494 168.308 16.0678C168.019 15.8862 167.677 15.7955 167.283 15.7955C166.849 15.7955 166.474 15.9032 166.157 16.1186C165.843 16.331 165.601 16.608 165.432 16.9496C165.263 17.2912 165.178 17.6574 165.178 18.0483V18.6761C165.178 19.2116 165.27 19.6656 165.455 20.038C165.643 20.4073 165.903 20.6889 166.235 20.8828C166.568 21.0736 166.954 21.169 167.394 21.169C167.68 21.169 167.939 21.129 168.17 21.049C168.403 20.9659 168.605 20.8428 168.774 20.6797C168.944 20.5135 169.074 20.3073 169.167 20.0611L170.219 20.3565C170.108 20.7135 169.922 21.0275 169.661 21.2983C169.399 21.5661 169.076 21.7753 168.691 21.9261C168.307 22.0739 167.874 22.1477 167.394 22.1477ZM174.665 22.1477C174.074 22.1477 173.552 21.9985 173.1 21.6999C172.648 21.3983 172.294 20.9736 172.038 20.4258C171.783 19.8749 171.655 19.224 171.655 18.473C171.655 17.7282 171.783 17.0819 172.038 16.5341C172.294 15.9863 172.649 15.5631 173.105 15.2646C173.56 14.966 174.086 14.8168 174.683 14.8168C175.145 14.8168 175.51 14.8937 175.778 15.0476C176.048 15.1984 176.255 15.3707 176.396 15.5646C176.541 15.7554 176.653 15.9124 176.733 16.0355H176.825V12.5455H177.915V22H176.862V20.9105H176.733C176.653 21.0398 176.539 21.2029 176.392 21.3999C176.244 21.5937 176.033 21.7676 175.759 21.9215C175.485 22.0723 175.12 22.1477 174.665 22.1477ZM174.813 21.169C175.25 21.169 175.619 21.0552 175.921 20.8274C176.222 20.5966 176.452 20.2781 176.608 19.8718C176.765 19.4625 176.844 18.9901 176.844 18.4545C176.844 17.9252 176.767 17.462 176.613 17.065C176.459 16.6649 176.231 16.354 175.93 16.1325C175.628 15.9078 175.256 15.7955 174.813 15.7955C174.351 15.7955 173.966 15.9139 173.659 16.1509C173.354 16.3848 173.125 16.7034 172.971 17.1065C172.82 17.5066 172.744 17.956 172.744 18.4545C172.744 18.9593 172.821 19.4179 172.975 19.8303C173.132 20.2396 173.363 20.5658 173.668 20.8089C173.976 21.049 174.357 21.169 174.813 21.169ZM186.802 14.9091V15.8324H183.127V14.9091H186.802ZM184.198 13.2102H185.287V19.9688C185.287 20.2765 185.332 20.5073 185.421 20.6612C185.514 20.812 185.631 20.9136 185.772 20.9659C185.917 21.0152 186.069 21.0398 186.229 21.0398C186.349 21.0398 186.448 21.0336 186.525 21.0213C186.602 21.0059 186.663 20.9936 186.709 20.9844L186.931 21.9631C186.857 21.9908 186.754 22.0185 186.622 22.0462C186.489 22.0769 186.322 22.0923 186.118 22.0923C185.811 22.0923 185.509 22.0262 185.214 21.8938C184.921 21.7615 184.678 21.5599 184.484 21.2891C184.293 21.0182 184.198 20.6766 184.198 20.2642V13.2102ZM189.682 17.7344V22H188.593V12.5455H189.682V16.017H189.775C189.941 15.6508 190.19 15.36 190.523 15.1445C190.858 14.926 191.304 14.8168 191.861 14.8168C192.345 14.8168 192.768 14.9137 193.131 15.1076C193.494 15.2984 193.776 15.5923 193.976 15.9893C194.179 16.3833 194.28 16.8849 194.28 17.4943V22H193.191V17.5682C193.191 17.005 193.045 16.5695 192.752 16.2617C192.463 15.9509 192.061 15.7955 191.547 15.7955C191.19 15.7955 190.87 15.8709 190.587 16.0217C190.307 16.1725 190.086 16.3925 189.922 16.6818C189.762 16.9711 189.682 17.322 189.682 17.7344ZM196.274 22V14.9091H197.363V22H196.274ZM196.828 13.7273C196.615 13.7273 196.432 13.6549 196.278 13.5103C196.127 13.3656 196.052 13.1918 196.052 12.9886C196.052 12.7855 196.127 12.6116 196.278 12.467C196.432 12.3223 196.615 12.25 196.828 12.25C197.04 12.25 197.221 12.3223 197.372 12.467C197.526 12.6116 197.603 12.7855 197.603 12.9886C197.603 13.1918 197.526 13.3656 197.372 13.5103C197.221 13.6549 197.04 13.7273 196.828 13.7273ZM204.381 16.4972L203.403 16.7741C203.341 16.611 203.25 16.4525 203.13 16.2987C203.013 16.1417 202.853 16.0124 202.65 15.9109C202.447 15.8093 202.187 15.7585 201.87 15.7585C201.436 15.7585 201.074 15.8585 200.785 16.0586C200.499 16.2556 200.356 16.5064 200.356 16.8111C200.356 17.0819 200.454 17.2958 200.651 17.4528C200.848 17.6097 201.156 17.7405 201.574 17.8452L202.627 18.1037C203.261 18.2576 203.733 18.493 204.044 18.81C204.355 19.1239 204.51 19.5286 204.51 20.0241C204.51 20.4304 204.394 20.7936 204.16 21.1136C203.929 21.4337 203.606 21.6861 203.19 21.8707C202.775 22.0554 202.291 22.1477 201.741 22.1477C201.017 22.1477 200.419 21.9908 199.945 21.6768C199.471 21.3629 199.171 20.9044 199.045 20.3011L200.079 20.0426C200.177 20.4242 200.363 20.7105 200.637 20.9013C200.914 21.0921 201.276 21.1875 201.722 21.1875C202.23 21.1875 202.633 21.0798 202.932 20.8643C203.233 20.6458 203.384 20.3842 203.384 20.0795C203.384 19.8333 203.298 19.6271 203.126 19.4609C202.953 19.2917 202.689 19.1655 202.331 19.0824L201.15 18.8054C200.5 18.6515 200.023 18.413 199.719 18.0898C199.417 17.7636 199.266 17.3558 199.266 16.8665C199.266 16.4664 199.378 16.1125 199.603 15.8047C199.831 15.4969 200.14 15.2553 200.531 15.0799C200.925 14.9045 201.371 14.8168 201.87 14.8168C202.572 14.8168 203.122 14.9706 203.523 15.2784C203.926 15.5862 204.212 15.9924 204.381 16.4972ZM211.099 12.5455V22H209.954V12.5455H211.099ZM214.337 17.7344V22H213.247V14.9091H214.3V16.017H214.392C214.558 15.657 214.811 15.3677 215.149 15.1491C215.488 14.9276 215.925 14.8168 216.46 14.8168C216.94 14.8168 217.36 14.9152 217.721 15.1122C218.081 15.3061 218.361 15.6016 218.561 15.9986C218.761 16.3925 218.861 16.8911 218.861 17.4943V22H217.771V17.5682C217.771 17.0111 217.627 16.5772 217.337 16.2663C217.048 15.9524 216.651 15.7955 216.146 15.7955C215.799 15.7955 215.488 15.8709 215.214 16.0217C214.943 16.1725 214.729 16.3925 214.572 16.6818C214.415 16.9711 214.337 17.322 214.337 17.7344ZM225.69 24.6591V20.9105H225.597C225.517 21.0398 225.403 21.2029 225.256 21.3999C225.108 21.5937 224.897 21.7676 224.623 21.9215C224.349 22.0723 223.985 22.1477 223.529 22.1477C222.938 22.1477 222.417 21.9985 221.964 21.6999C221.512 21.3983 221.158 20.9736 220.902 20.4258C220.647 19.8749 220.519 19.224 220.519 18.473C220.519 17.7282 220.647 17.0819 220.902 16.5341C221.158 15.9863 221.513 15.5631 221.969 15.2646C222.424 14.966 222.951 14.8168 223.548 14.8168C224.009 14.8168 224.374 14.8937 224.642 15.0476C224.913 15.1984 225.119 15.3707 225.26 15.5646C225.405 15.7554 225.517 15.9124 225.597 16.0355H225.727V14.9091H226.779V24.6591H225.69ZM223.677 21.169C224.114 21.169 224.483 21.0552 224.785 20.8274C225.086 20.5966 225.316 20.2781 225.473 19.8718C225.63 19.4625 225.708 18.9901 225.708 18.4545C225.708 17.9252 225.631 17.462 225.477 17.065C225.323 16.6649 225.096 16.354 224.794 16.1325C224.493 15.9078 224.12 15.7955 223.677 15.7955C223.215 15.7955 222.831 15.9139 222.523 16.1509C222.218 16.3848 221.989 16.7034 221.835 17.1065C221.684 17.5066 221.609 17.956 221.609 18.4545C221.609 18.9593 221.686 19.4179 221.84 19.8303C221.997 20.2396 222.227 20.5658 222.532 20.8089C222.84 21.049 223.221 21.169 223.677 21.169ZM233.242 19.1009V14.9091H234.332V22H233.242V20.7997H233.168C233.002 21.1598 232.744 21.466 232.393 21.7184C232.042 21.9677 231.599 22.0923 231.063 22.0923C230.62 22.0923 230.226 21.9954 229.881 21.8015C229.537 21.6045 229.266 21.3091 229.069 20.9151C228.872 20.5181 228.774 20.018 228.774 19.4148V14.9091H229.863V19.3409C229.863 19.858 230.008 20.2704 230.297 20.5781C230.589 20.8859 230.962 21.0398 231.414 21.0398C231.685 21.0398 231.96 20.9705 232.241 20.832C232.524 20.6935 232.761 20.4812 232.951 20.195C233.145 19.9087 233.242 19.544 233.242 19.1009ZM236.327 22V14.9091H237.417V22H236.327ZM236.881 13.7273C236.669 13.7273 236.486 13.6549 236.332 13.5103C236.181 13.3656 236.106 13.1918 236.106 12.9886C236.106 12.7855 236.181 12.6116 236.332 12.467C236.486 12.3223 236.669 12.25 236.881 12.25C237.094 12.25 237.275 12.3223 237.426 12.467C237.58 12.6116 237.657 12.7855 237.657 12.9886C237.657 13.1918 237.58 13.3656 237.426 13.5103C237.275 13.6549 237.094 13.7273 236.881 13.7273ZM239.412 22V14.9091H240.465V15.9801H240.539C240.668 15.6293 240.902 15.3446 241.24 15.1261C241.579 14.9076 241.96 14.7983 242.385 14.7983C242.465 14.7983 242.565 14.7998 242.685 14.8029C242.805 14.806 242.896 14.8106 242.958 14.8168V15.9247C242.921 15.9155 242.836 15.9016 242.704 15.8832C242.574 15.8616 242.438 15.8509 242.293 15.8509C241.948 15.8509 241.64 15.9232 241.37 16.0678C241.102 16.2094 240.889 16.4064 240.733 16.6587C240.579 16.908 240.502 17.1927 240.502 17.5128V22H239.412ZM245.167 24.6591C244.982 24.6591 244.817 24.6437 244.673 24.6129C244.528 24.5852 244.428 24.5575 244.373 24.5298L244.65 23.5696C244.914 23.6373 245.148 23.6619 245.351 23.6435C245.554 23.625 245.734 23.5342 245.891 23.3711C246.051 23.2111 246.198 22.951 246.33 22.5909L246.533 22.0369L243.911 14.9091H245.093L247.05 20.5597H247.124L249.081 14.9091H250.263L247.253 23.0341C247.118 23.4003 246.95 23.7035 246.75 23.9435C246.55 24.1867 246.318 24.3667 246.053 24.4837C245.791 24.6006 245.496 24.6591 245.167 24.6591Z"
                                fill="#1D2939" />
                            <path
                                d="M40.8281 40V39.2969L43.4687 36.4062C43.7786 36.0677 44.0339 35.7734 44.2344 35.5234C44.4349 35.2708 44.5833 35.0339 44.6797 34.8125C44.7786 34.5885 44.8281 34.3542 44.8281 34.1094C44.8281 33.8281 44.7604 33.5846 44.625 33.3789C44.4922 33.1732 44.3099 33.0143 44.0781 32.9023C43.8464 32.7904 43.5859 32.7344 43.2969 32.7344C42.9896 32.7344 42.7214 32.7982 42.4922 32.9258C42.2656 33.0508 42.0898 33.2266 41.9648 33.4531C41.8424 33.6797 41.7813 33.9453 41.7813 34.25H40.8594C40.8594 33.7812 40.9674 33.3698 41.1836 33.0156C41.3997 32.6615 41.694 32.3854 42.0664 32.1875C42.4414 31.9896 42.862 31.8906 43.3281 31.8906C43.7969 31.8906 44.2122 31.9896 44.5742 32.1875C44.9362 32.3854 45.2201 32.6523 45.4258 32.9883C45.6315 33.3242 45.7344 33.6979 45.7344 34.1094C45.7344 34.4036 45.681 34.6914 45.5742 34.9727C45.4701 35.2513 45.2878 35.5625 45.0273 35.9062C44.7695 36.2474 44.4115 36.6641 43.9531 37.1562L42.1563 39.0781V39.1406H45.875V40H40.8281ZM50.1914 40.1094C49.6758 40.1094 49.2161 40.0208 48.8125 39.8437C48.4115 39.6667 48.0924 39.4206 47.8555 39.1055C47.6211 38.7878 47.4935 38.4193 47.4727 38H48.457C48.4779 38.2578 48.5664 38.4805 48.7227 38.668C48.8789 38.8529 49.0833 38.9961 49.3359 39.0977C49.5885 39.1992 49.8685 39.25 50.1758 39.25C50.5195 39.25 50.8242 39.1901 51.0898 39.0703C51.3555 38.9505 51.5638 38.7839 51.7148 38.5703C51.8659 38.3568 51.9414 38.1094 51.9414 37.8281C51.9414 37.5339 51.8685 37.2747 51.7227 37.0508C51.5768 36.8242 51.3633 36.6471 51.082 36.5195C50.8008 36.3919 50.457 36.3281 50.0508 36.3281H49.4102V35.4687H50.0508C50.3685 35.4687 50.6471 35.4115 50.8867 35.2969C51.1289 35.1823 51.3177 35.0208 51.4531 34.8125C51.5911 34.6042 51.6602 34.3594 51.6602 34.0781C51.6602 33.8073 51.6003 33.5716 51.4805 33.3711C51.3607 33.1706 51.1914 33.0143 50.9727 32.9023C50.7565 32.7904 50.5013 32.7344 50.207 32.7344C49.931 32.7344 49.6706 32.7852 49.4258 32.8867C49.1836 32.9857 48.9857 33.1302 48.832 33.3203C48.6784 33.5078 48.5951 33.7344 48.582 34H47.6445C47.6602 33.5807 47.7865 33.2135 48.0234 32.8984C48.2604 32.5807 48.5703 32.3333 48.9531 32.1562C49.3385 31.9792 49.7617 31.8906 50.2227 31.8906C50.7174 31.8906 51.1419 31.9909 51.4961 32.1914C51.8503 32.3893 52.1224 32.651 52.3125 32.9766C52.5026 33.3021 52.5977 33.6536 52.5977 34.0313C52.5977 34.4818 52.4792 34.8659 52.2422 35.1836C52.0078 35.5013 51.6888 35.7214 51.2852 35.8438V35.9062C51.7904 35.9896 52.1849 36.2044 52.4688 36.5508C52.7526 36.8945 52.8945 37.3203 52.8945 37.8281C52.8945 38.263 52.776 38.6536 52.5391 39C52.3047 39.3437 51.9844 39.6146 51.5781 39.8125C51.1719 40.0104 50.7096 40.1094 50.1914 40.1094ZM57.9453 35.5703V36.4297H54.4453V35.5703H57.9453ZM59.1758 40V39.2969L61.8164 36.4062C62.1263 36.0677 62.3815 35.7734 62.582 35.5234C62.7826 35.2708 62.931 35.0339 63.0273 34.8125C63.1263 34.5885 63.1758 34.3542 63.1758 34.1094C63.1758 33.8281 63.1081 33.5846 62.9727 33.3789C62.8398 33.1732 62.6576 33.0143 62.4258 32.9023C62.194 32.7904 61.9336 32.7344 61.6445 32.7344C61.3372 32.7344 61.069 32.7982 60.8398 32.9258C60.6133 33.0508 60.4375 33.2266 60.3125 33.4531C60.1901 33.6797 60.1289 33.9453 60.1289 34.25H59.207C59.207 33.7812 59.3151 33.3698 59.5313 33.0156C59.7474 32.6615 60.0417 32.3854 60.4141 32.1875C60.7891 31.9896 61.2096 31.8906 61.6758 31.8906C62.1445 31.8906 62.5599 31.9896 62.9219 32.1875C63.2839 32.3854 63.5677 32.6523 63.7734 32.9883C63.9792 33.3242 64.082 33.6979 64.082 34.1094C64.082 34.4036 64.0286 34.6914 63.9219 34.9727C63.8177 35.2513 63.6354 35.5625 63.375 35.9062C63.1172 36.2474 62.7591 36.6641 62.3008 37.1562L60.5039 39.0781V39.1406H64.2227V40H59.1758ZM69.2891 35.5703V36.4297H65.7891V35.5703H69.2891ZM70.5195 40V39.2969L73.1602 36.4062C73.4701 36.0677 73.7253 35.7734 73.9258 35.5234C74.1263 35.2708 74.2747 35.0339 74.3711 34.8125C74.4701 34.5885 74.5195 34.3542 74.5195 34.1094C74.5195 33.8281 74.4518 33.5846 74.3164 33.3789C74.1836 33.1732 74.0013 33.0143 73.7695 32.9023C73.5378 32.7904 73.2773 32.7344 72.9883 32.7344C72.681 32.7344 72.4128 32.7982 72.1836 32.9258C71.957 33.0508 71.7813 33.2266 71.6563 33.4531C71.5339 33.6797 71.4727 33.9453 71.4727 34.25H70.5508C70.5508 33.7812 70.6589 33.3698 70.875 33.0156C71.0911 32.6615 71.3854 32.3854 71.7578 32.1875C72.1328 31.9896 72.5534 31.8906 73.0195 31.8906C73.4883 31.8906 73.9036 31.9896 74.2656 32.1875C74.6276 32.3854 74.9115 32.6523 75.1172 32.9883C75.3229 33.3242 75.4258 33.6979 75.4258 34.1094C75.4258 34.4036 75.3724 34.6914 75.2656 34.9727C75.1615 35.2513 74.9792 35.5625 74.7188 35.9062C74.4609 36.2474 74.1029 36.6641 73.6445 37.1562L71.8477 39.0781V39.1406H75.5664V40H70.5195ZM79.7891 40.1094C79.2005 40.1094 78.6992 39.9492 78.2852 39.6289C77.8711 39.306 77.5547 38.8385 77.3359 38.2266C77.1172 37.612 77.0078 36.8698 77.0078 36C77.0078 35.1354 77.1172 34.3971 77.3359 33.7852C77.5573 33.1706 77.875 32.7018 78.2891 32.3789C78.7057 32.0534 79.2057 31.8906 79.7891 31.8906C80.3724 31.8906 80.8711 32.0534 81.2852 32.3789C81.7018 32.7018 82.0195 33.1706 82.2383 33.7852C82.4596 34.3971 82.5703 35.1354 82.5703 36C82.5703 36.8698 82.4609 37.612 82.2422 38.2266C82.0234 38.8385 81.707 39.306 81.293 39.6289C80.8789 39.9492 80.3776 40.1094 79.7891 40.1094ZM79.7891 39.25C80.3724 39.25 80.8255 38.9687 81.1484 38.4062C81.4714 37.8437 81.6328 37.0417 81.6328 36C81.6328 35.3073 81.5586 34.7174 81.4102 34.2305C81.2643 33.7435 81.0534 33.3724 80.7773 33.1172C80.5039 32.862 80.1745 32.7344 79.7891 32.7344C79.2109 32.7344 78.7591 33.0195 78.4336 33.5898C78.1081 34.1576 77.9453 34.9609 77.9453 36C77.9453 36.6927 78.0182 37.2812 78.1641 37.7656C78.3099 38.25 78.5195 38.6185 78.793 38.8711C79.069 39.1237 79.401 39.25 79.7891 39.25ZM84.0547 40V39.2969L86.6953 36.4062C87.0052 36.0677 87.2604 35.7734 87.4609 35.5234C87.6615 35.2708 87.8099 35.0339 87.9063 34.8125C88.0052 34.5885 88.0547 34.3542 88.0547 34.1094C88.0547 33.8281 87.987 33.5846 87.8516 33.3789C87.7188 33.1732 87.5365 33.0143 87.3047 32.9023C87.0729 32.7904 86.8125 32.7344 86.5234 32.7344C86.2161 32.7344 85.9479 32.7982 85.7188 32.9258C85.4922 33.0508 85.3164 33.2266 85.1914 33.4531C85.069 33.6797 85.0078 33.9453 85.0078 34.25H84.0859C84.0859 33.7812 84.194 33.3698 84.4102 33.0156C84.6263 32.6615 84.9206 32.3854 85.293 32.1875C85.668 31.9896 86.0885 31.8906 86.5547 31.8906C87.0234 31.8906 87.4388 31.9896 87.8008 32.1875C88.1628 32.3854 88.4466 32.6523 88.6523 32.9883C88.8581 33.3242 88.9609 33.6979 88.9609 34.1094C88.9609 34.4036 88.9076 34.6914 88.8008 34.9727C88.6966 35.2513 88.5143 35.5625 88.2539 35.9062C87.9961 36.2474 87.638 36.6641 87.1797 37.1562L85.3828 39.0781V39.1406H89.1016V40H84.0547ZM90.7148 40V39.2969L93.3555 36.4062C93.6654 36.0677 93.9206 35.7734 94.1211 35.5234C94.3216 35.2708 94.4701 35.0339 94.5664 34.8125C94.6654 34.5885 94.7148 34.3542 94.7148 34.1094C94.7148 33.8281 94.6471 33.5846 94.5117 33.3789C94.3789 33.1732 94.1966 33.0143 93.9648 32.9023C93.7331 32.7904 93.4727 32.7344 93.1836 32.7344C92.8763 32.7344 92.6081 32.7982 92.3789 32.9258C92.1523 33.0508 91.9766 33.2266 91.8516 33.4531C91.7292 33.6797 91.668 33.9453 91.668 34.25H90.7461C90.7461 33.7812 90.8542 33.3698 91.0703 33.0156C91.2865 32.6615 91.5807 32.3854 91.9531 32.1875C92.3281 31.9896 92.7487 31.8906 93.2148 31.8906C93.6836 31.8906 94.099 31.9896 94.4609 32.1875C94.8229 32.3854 95.1068 32.6523 95.3125 32.9883C95.5182 33.3242 95.6211 33.6979 95.6211 34.1094C95.6211 34.4036 95.5677 34.6914 95.4609 34.9727C95.3568 35.2513 95.1745 35.5625 94.9141 35.9062C94.6562 36.2474 94.2982 36.6641 93.8398 37.1562L92.043 39.0781V39.1406H95.7617V40H90.7148ZM102.734 37.7187C102.419 37.7187 102.132 37.6419 101.871 37.4883C101.611 37.332 101.402 37.1237 101.246 36.8633C101.092 36.6029 101.016 36.3151 101.016 36C101.016 35.6823 101.092 35.3945 101.246 35.1367C101.402 34.8763 101.611 34.6693 101.871 34.5156C102.132 34.3594 102.419 34.2812 102.734 34.2812C103.052 34.2812 103.34 34.3594 103.598 34.5156C103.858 34.6693 104.065 34.8763 104.219 35.1367C104.375 35.3945 104.453 35.6823 104.453 36C104.453 36.3151 104.375 36.6029 104.219 36.8633C104.065 37.1237 103.858 37.332 103.598 37.4883C103.34 37.6419 103.052 37.7187 102.734 37.7187ZM112.562 32V40H111.594V33.0156H111.547L109.594 34.3125V33.3281L111.594 32H112.562ZM114.676 38.3594V37.5625L118.191 32H118.77V33.2344H118.379L115.723 37.4375V37.5H120.457V38.3594H114.676ZM118.441 40V38.1172V37.7461V32H119.363V40H118.441ZM122.608 38.9766C122.416 38.9766 122.25 38.9076 122.112 38.7695C121.974 38.6315 121.905 38.4661 121.905 38.2734C121.905 38.0807 121.974 37.9154 122.112 37.7773C122.25 37.6393 122.416 37.5703 122.608 37.5703C122.801 37.5703 122.966 37.6393 123.104 37.7773C123.243 37.9154 123.312 38.0807 123.312 38.2734C123.312 38.401 123.279 38.5182 123.214 38.625C123.151 38.7318 123.067 38.8177 122.96 38.8828C122.856 38.9453 122.739 38.9766 122.608 38.9766ZM122.608 34.9297C122.416 34.9297 122.25 34.8607 122.112 34.7227C121.974 34.5846 121.905 34.4193 121.905 34.2266C121.905 34.0339 121.974 33.8685 122.112 33.7305C122.25 33.5924 122.416 33.5234 122.608 33.5234C122.801 33.5234 122.966 33.5924 123.104 33.7305C123.243 33.8685 123.312 34.0339 123.312 34.2266C123.312 34.3542 123.279 34.4714 123.214 34.5781C123.151 34.6849 123.067 34.7708 122.96 34.8359C122.856 34.8984 122.739 34.9297 122.608 34.9297ZM124.95 40V39.2969L127.591 36.4062C127.901 36.0677 128.156 35.7734 128.356 35.5234C128.557 35.2708 128.705 35.0339 128.802 34.8125C128.901 34.5885 128.95 34.3542 128.95 34.1094C128.95 33.8281 128.882 33.5846 128.747 33.3789C128.614 33.1732 128.432 33.0143 128.2 32.9023C127.968 32.7904 127.708 32.7344 127.419 32.7344C127.112 32.7344 126.843 32.7982 126.614 32.9258C126.388 33.0508 126.212 33.2266 126.087 33.4531C125.965 33.6797 125.903 33.9453 125.903 34.25H124.981C124.981 33.7812 125.09 33.3698 125.306 33.0156C125.522 32.6615 125.816 32.3854 126.188 32.1875C126.563 31.9896 126.984 31.8906 127.45 31.8906C127.919 31.8906 128.334 31.9896 128.696 32.1875C129.058 32.3854 129.342 32.6523 129.548 32.9883C129.754 33.3242 129.856 33.6979 129.856 34.1094C129.856 34.4036 129.803 34.6914 129.696 34.9727C129.592 35.2513 129.41 35.5625 129.149 35.9062C128.892 36.2474 128.534 36.6641 128.075 37.1562L126.278 39.0781V39.1406H129.997V40H124.95ZM131.61 40V39.2969L134.251 36.4062C134.561 36.0677 134.816 35.7734 135.017 35.5234C135.217 35.2708 135.366 35.0339 135.462 34.8125C135.561 34.5885 135.61 34.3542 135.61 34.1094C135.61 33.8281 135.543 33.5846 135.407 33.3789C135.274 33.1732 135.092 33.0143 134.86 32.9023C134.629 32.7904 134.368 32.7344 134.079 32.7344C133.772 32.7344 133.504 32.7982 133.274 32.9258C133.048 33.0508 132.872 33.2266 132.747 33.4531C132.625 33.6797 132.563 33.9453 132.563 34.25H131.642C131.642 33.7812 131.75 33.3698 131.966 33.0156C132.182 32.6615 132.476 32.3854 132.849 32.1875C133.224 31.9896 133.644 31.8906 134.11 31.8906C134.579 31.8906 134.994 31.9896 135.356 32.1875C135.718 32.3854 136.002 32.6523 136.208 32.9883C136.414 33.3242 136.517 33.6979 136.517 34.1094C136.517 34.4036 136.463 34.6914 136.356 34.9727C136.252 35.2513 136.07 35.5625 135.81 35.9062C135.552 36.2474 135.194 36.6641 134.735 37.1562L132.938 39.0781V39.1406H136.657V40H131.61Z"
                                fill="#667085" />
                            <rect x="32.5" y="0.5" width="383" height="51" rx="3.5"
                                stroke="#E4E7EC" />
                        </svg>
                    </div>
                </div>
                <div class="box-white br-12 pl-0 pr-0 mb-0">
                    <div class="pl-16 pr-16" style="border-bottom: 1px solid #F2F4F7; margin-bottom: 16px;">
                        <p style="font-size: 16px; font-weight: bold; margin-bottom: 12px;">Noticeboard
                            <button type="button" class="btn-white pull-right" data-toggle="modal"data-target="#add_noticeboard"> 
							<svg width="18" height="18" viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M9 3.75V14.25M3.75 9H14.25" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                Add</button>
                        </p>
                    </div>
                    <div class="pl-16 pr-16">
                        <div class="box-gray notice" id="notice">
                            @foreach ($notice as $i => $notices)
                                <p class="fw-400 mb-0"
                                    style="color: #1D2939; font-weight: 400; font-size: 13px; line-height: 19px;color: #1D2939;">
                                    {{ $notices->Description }} </p>
                                <p class="fw-400 mb-0" style="color: #1D2939; font-size: 13px;">
                                    <a href="#">
                                        @if (has_permission('testimonial_delete'))
                                            <a href="{{ url('admin/dashboard/' . Crypt::encryptString($notices->id)) }}"
                                                onclick="return confirm('Are you sure? You will not be able to recover this user and related properties data.')">
												<i class="md md-delete Delete"></i></a>
                                        @endif
                                    </a>

                                <div class="edit">
                                    @if (has_permission('user_update'))
                                        <button class="btn btn-medium block" data-toggle="modal" data-target="#edit_noticeboard" style="float: right;margin-top: -5px;" height="14">
										<svg width="18"
                                                    style="float: right;margin-top: -10px;margin-right: -3px;"
                                                    height="14" viewBox="0 0 18 14" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M0.75 7C0.75 7 3.75 1 9 1C14.25 1 17.25 7 17.25 7C17.25 7 14.25 13 9 13C3.75 13 0.75 7 0.75 7Z"
                                                        stroke="#475467" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                    <path
                                                        d="M9 9.25C10.2426 9.25 11.25 8.24264 11.25 7C11.25 5.75736 10.2426 4.75 9 4.75C7.75736 4.75 6.75 5.75736 6.75 7C6.75 8.24264 7.75736 9.25 9 9.25Z"
                                                        stroke="#475467" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                        </button>
                                    @endif
                                </div>
                                </p>
                                <div class="modal fade" id="edit_noticeboard" tabindex="-1"
                                    aria-labelledby="edit_noticeboard" aria-hidden="true">
                                    <div class="modal-dialog mw-736">
                                        <div class="modal-content">
                                            <div class="modal-header pt-14 pb-14 pl-16 pr-16">
                                                <h5 class="modal-title fs-14 lh-24 c-10" id="exampleModalLabel">
                                                    NoticeBorad</h5>
                                                <svg data-dismiss="modal" aria-label="Close" width="22"
                                                    height="22" viewBox="0 0 22 22" fill="none"
                                                    xmlns="http://www.w3.org/2000/svg">
                                                    <path
                                                        d="M14 8L8 14M8 8L14 14M21 11C21 16.5228 16.5228 21 11 21C5.47715 21 1 16.5228 1 11C1 5.47715 5.47715 1 11 1C16.5228 1 21 5.47715 21 11Z"
                                                        stroke="#667085" stroke-width="1.5" stroke-linecap="round"
                                                        stroke-linejoin="round" />
                                                </svg>
                                            </div>
                                            <div class="modal-body p-20">
                                                <div class="row pb">
                                                    {!! Form::open(['role' => 'form', 'enctype' => 'multipart/form-data']) !!}
                                                    <input type="hidden" name="id"
                                                        value="{{ isset($notices->id) ? $notices->id : null }}">
                                                    <div class="col-6 right">
                                                        <div class="input_box">
                                                            <label for="" class="col-sm-3 control-label"
                                                                style="padding-bottom: 4px;">Heading</label>
                                                            <input type="text" name="Headings" id="Headings"
                                                                value="{{ isset($notices->Headings) ? $notices->Headings : old('Headings') }}"
                                                                class="text required  ac" style="border-radius: 10px;">
                                                        </div>
                                                        <div class="input_box">
                                                            <label for="" class="col-sm-3 control-label"
                                                                style="padding-bottom: 4px;">Description</label>
                                                            <textarea name="Description" class="text required" style="border-radius: 10px;height: 34px;">{{ isset($notices->Description) ? stripslashes($notices->Description) : old('Description') }}</textarea>

                                                        </div>
                                                    </div>
                                                    <div class="col-6 right" style="padding-right: 21px;">
                                                        <div class="input_box" style="margin-bottom">
                                                            <label for="" class="col-sm-3 control-label"
                                                                style="padding-bottom: 4px;"> Assign </label>
                                                            <select class="form-select ph" name="assign"
                                                                id="assign">

                                                                <option value="">Assign to User</option>
                                                                @foreach ($User as $_user)
                                                                    <option value="{{ $_user->full_name }}">
                                                                        {{ $_user->full_name }}</option>
                                                                @endforeach
                                                            </select>
                                                        </div>
                                                        <div class="input_box">
                                                            <label for="" class="col-sm-3 control-label"
                                                                style="padding-bottom: 4px;padding-top: 15px;">
                                                                Date</label>
                                                            <input type="date" name="date" id="date"
                                                                class="text required" style="border-radius: 10px;"
                                                                value="{{ isset($notices->date) ? $notices->date : old('date') }}">

                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="form-group ab">
                                                    <div class="col-md-offset-3 col-sm-9 " style="display: flex">
                                                        <button type="button"
                                                            class="btn btn_outline p7_14 fs-14 lh-18 fw-600 c-1d"
                                                            data-dismiss="modal" fdprocessedid="4wpl3z"
                                                            style="margin-right: 10px;">Cancel</button>

                                                        <button type="submit" class="btn btn-primary"
                                                            style="background-color: #12B76A !important;  border: none !important;margin-right: 16px;">Save</button>
                                                    </div>
                                                    {!! Form::close() !!}
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <p class="fw-400 mb-0"
                                    style="color: #667085; font-weight: 400;
                font-size: 11px;
                line-height: 17px; margin-top: -10px;">
                                    {{ $notices->date }}</p>
                                <p class="fw-400 mb-0 fbb" style="color: #667085; font-size: 11px;">by <span
                                        style="color: #0086C9;">{{ $notices->assign }}</span></p>
                            @endforeach
                            {{-- <div class="box-gray">
                <p class="fw-400 mb-0" style="color: #1D2939; font-size: 13px;">Tomorrow is a Holiday
                    <a href="#"><svg width="18" style="float: right;" height="14" viewBox="0 0 18 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 7C0.75 7 3.75 1 9 1C14.25 1 17.25 7 17.25 7C17.25 7 14.25 13 9 13C3.75 13 0.75 7 0.75 7Z" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M9 9.25C10.2426 9.25 11.25 8.24264 11.25 7C11.25 5.75736 10.2426 4.75 9 4.75C7.75736 4.75 6.75 5.75736 6.75 7C6.75 8.24264 7.75736 9.25 9 9.25Z" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                    <!--<a href="#"><svg width="16" style="float: right; margin-right: 11px;" height="18" viewBox="0 0 16 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.25 4.5H2.75M2.75 4.5H14.75M2.75 4.5V15C2.75 15.3978 2.90804 15.7794 3.18934 16.0607C3.47064 16.342 3.85218 16.5 4.25 16.5H11.75C12.1478 16.5 12.5294 16.342 12.8107 16.0607C13.092 15.7794 13.25 15.3978 13.25 15V4.5H2.75ZM5 4.5V3C5 2.60218 5.15804 2.22064 5.43934 1.93934C5.72064 1.65804 6.10218 1.5 6.5 1.5H9.5C9.89782 1.5 10.2794 1.65804 10.5607 1.93934C10.842 2.22064 11 2.60218 11 3V4.5" stroke="#D92D20" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a>-->
                </p>
                <p class="fw-400 mb-0" style="color: #667085; font-size: 11px;">23-2-2022 • 14:22</p>
                <p class="fw-400 mb-0" style="color: #667085; font-size: 11px;">by <span style="color: #0086C9;">Benny</span></p>
            </div> --}}

                            {{-- <div class="box-gray mb-0">
                <p class="fw-400 mb-0" style="color: #1D2939; font-size: 13px;">New Project Added • Start Marketing
                    <a href="#"><svg width="18" style="float: right;" height="14" viewBox="0 0 18 14" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M0.75 7C0.75 7 3.75 1 9 1C14.25 1 17.25 7 17.25 7C17.25 7 14.25 13 9 13C3.75 13 0.75 7 0.75 7Z" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M9 9.25C10.2426 9.25 11.25 8.24264 11.25 7C11.25 5.75736 10.2426 4.75 9 4.75C7.75736 4.75 6.75 5.75736 6.75 7C6.75 8.24264 7.75736 9.25 9 9.25Z" stroke="#475467" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a>
                    <!--<a href="#"><svg width="16" style="float: right; margin-right: 11px;" height="18" viewBox="0 0 16 18" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M1.25 4.5H2.75M2.75 4.5H14.75M2.75 4.5V15C2.75 15.3978 2.90804 15.7794 3.18934 16.0607C3.47064 16.342 3.85218 16.5 4.25 16.5H11.75C12.1478 16.5 12.5294 16.342 12.8107 16.0607C13.092 15.7794 13.25 15.3978 13.25 15V4.5H2.75ZM5 4.5V3C5 2.60218 5.15804 2.22064 5.43934 1.93934C5.72064 1.65804 6.10218 1.5 6.5 1.5H9.5C9.89782 1.5 10.2794 1.65804 10.5607 1.93934C10.842 2.22064 11 2.60218 11 3V4.5" stroke="#D92D20" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg></a>-->
                </p>
                <p class="fw-400 mb-0" style="color: #667085; font-size: 11px;">23-2-2022 • 14:22</p>
                <p class="fw-400 mb-0" style="color: #667085; font-size: 11px;">by <span style="color: #0086C9;">John</span></p>
            </div> --}}
                        </div>
                    </div>
                </div>

            </div>
            <!-- Modal -->
            <div class="modal fade" id="add_noticeboard" tabindex="-1" aria-labelledby="exampleModalLabel"
                aria-hidden="true">
                <div class="modal-dialog mw-736">
                    <div class="modal-content">
                        <div class="modal-header pt-14 pb-14 pl-16 pr-16">
                            <h5 class="modal-title fs-14 lh-24 c-10" id="exampleModalLabel">NoticeBoard</h5>
                            <svg data-dismiss="modal" aria-label="Close" width="22" height="22"
                                viewBox="0 0 22 22" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M14 8L8 14M8 8L14 14M21 11C21 16.5228 16.5228 21 11 21C5.47715 21 1 16.5228 1 11C1 5.47715 5.47715 1 11 1C16.5228 1 21 5.47715 21 11Z"
                                    stroke="#667085" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" />
                            </svg>
                        </div>
                        <div class="modal-body p-20">
                            <div class="row pb">
                                {!! Form::open([
                                    'url' => ['admin/dashboard'],
                                    'class' => 'form-horizontal padding-15',
                                    'name' => 'add_form',
                                    'id' => 'add_form',
                                    'role' => 'form',
                                    'enctype' => 'multipart/form-data',
                                ]) !!}



                                <div class="col-6 right">
                                    <div class="input_box">
                                        <label for="" class="col-sm-3 control-label"
                                            style="padding-bottom: 4px;">Heading</label>
                                        <input type="text" name="Headings" id="Headings"
                                            class="text required  ac" style="border-radius: 10px;">
                                    </div>
                                    <div class="input_box">
                                        <label for="" class="col-sm-3 control-label"
                                            style="padding-bottom: 4px;">Description</label>
                                        <textarea name="Description" class="text required " style="border-radius: 10px;height: 35px;"></textarea>

                                    </div>
                                </div>
                                <div class="col-6 right" style="padding-right: 21px;">

                                    <div class="input_box" style="margin-bottom">
                                        <label for="" class="col-sm-3 control-label"
                                            style="padding-bottom: 4px;"> Assign </label>
                                        <select class="form-select ph" name="assign" id="assign">

                                            <option value="">Assign to User</option>
                                            @foreach ($User as $_user)
                                                <option value="{{ $_user->full_name }}">{{ $_user->full_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="input_box">
                                        <label for="" class="col-sm-3 control-label"
                                            style="padding-bottom: 4px;padding-top: 22px;"> Date</label>
                                        <input type="date" name="date" id="date" class="text required "
                                            style="border-radius: 10px;   padding-top: 7px;">

                                    </div>

                                </div>
                            </div>

                            <div class="form-group ab">
                                <div class="col-md-offset-3 col-sm-9 " style="display: flex">
                                    <button type="button" class="btn btn_outline p7_14 fs-14 lh-18 fw-600 c-1d"
                                        data-dismiss="modal" fdprocessedid="4wpl3z"
                                        style="margin-right: 10px;">Cancel</button>

                                    <button type="submit" class="btn btn-primary"
                                        style="background-color: #12B76A !important;
                        border: none !important; margin-right: 16px;">Save</button>

                                </div>

                                {!! Form::close() !!}
                            </div>
                        </div>
                    </div>
                </div>
				
				<script>					
					$(document).ready(function(){
						$('.btn-trans').click(function(){
							const id = #(this).attr('data-id');
							$.ajax({
								url: 'admin/dashboard/edittask/'+id,
								type: 'GET',
								data: {
									"id": id
								},
								success:function(data) {
								console.log(data);
								}
							})
						});
					});
				</script>
				<script>					
					$(document).ready(function(){
						$('.btn-medium').click(function(){
							const id = #(this).attr('data-id');
							$.ajax({
								url: 'admin/dashboard/noticeedit/'+id,
								type: 'GET',
								data: {
									"id": id
								},
								success:function(data) {
								console.log(data);
								}
							})
						});
					});
				</script>
            @endsection
