@extends('theme.layouts.main')

@section('content')
<section class="hero">
    <div class="wrap">
        <span class="kicker r"><span class="kicker__index kicker__index--auto"></span> @t('navigation.development')</span>
        <h1 class="hero__h1 r r--d1">@t('seo.h1_dev_stack')</h1>
        <p class="hero__lead r r--d2">@t('development.stack_intro_lead')</p>
    </div>
</section>

<section class="section u-pt-0" aria-label="@t('development.stack_section_label')">
    <div class="sec-head"><h2 class="r">@t('development.stack_section_heading')</h2><p class="r r--d1">@t('development.stack_intro')</p></div>
    <div class="stack-groups">
        <div class="stack-group r">
            <div class="stack-group__head">@t('development.stack_group_languages')</div>
            <div class="stack-row"><div class="stack-row__name">@t('development.stack_php_name')</div><div class="stack-row__why">@t('development.stack_php_why')</div></div>
            <div class="stack-row"><div class="stack-row__name">@t('development.stack_rust_name')</div><div class="stack-row__why">@t('development.stack_rust_why')</div></div>
            <div class="stack-row"><div class="stack-row__name">@t('development.stack_typescript_name')</div><div class="stack-row__why">@t('development.stack_typescript_why')</div></div>
        </div>
        <div class="stack-group r r--d1">
            <div class="stack-group__head">@t('development.stack_group_frameworks')</div>
            <div class="stack-row"><div class="stack-row__name">@t('development.stack_laravel_name')</div><div class="stack-row__why">@t('development.stack_laravel_why')</div></div>
            <div class="stack-row"><div class="stack-row__name">@t('development.stack_symfony_name')</div><div class="stack-row__why">@t('development.stack_symfony_why')</div></div>
            <div class="stack-row"><div class="stack-row__name">@t('development.stack_vue_name')</div><div class="stack-row__why">@t('development.stack_vue_why')</div></div>
            <div class="stack-row"><div class="stack-row__name">@t('development.stack_pulsar_name')</div><div class="stack-row__why">@t('development.stack_pulsar_why')</div></div>
        </div>
        <div class="stack-group r r--d2">
            <div class="stack-group__head">@t('development.stack_group_data_infra')</div>
            <div class="stack-row"><div class="stack-row__name">@t('development.stack_postgresql_name')</div><div class="stack-row__why">@t('development.stack_postgresql_why')</div></div>
            <div class="stack-row"><div class="stack-row__name">@t('development.stack_redis_name')</div><div class="stack-row__why">@t('development.stack_redis_why')</div></div>
            <div class="stack-row"><div class="stack-row__name">@t('development.stack_aws_name')</div><div class="stack-row__why">@t('development.stack_aws_why')</div></div>
        </div>
        <div class="stack-group r r--d3">
            <div class="stack-group__head">@t('development.stack_group_quality')</div>
            <div class="stack-row"><div class="stack-row__name">@t('development.stack_static_name')</div><div class="stack-row__why">@t('development.stack_static_why')</div></div>
            <div class="stack-row"><div class="stack-row__name">@t('development.stack_testing_name')</div><div class="stack-row__why">@t('development.stack_testing_why')</div></div>
            <div class="stack-row"><div class="stack-row__name">@t('development.stack_ci_name')</div><div class="stack-row__why">@t('development.stack_ci_why')</div></div>
        </div>
    </div>
    <div class="sec-head u-mt-12"><span class="kicker r"><span class="kicker__index">@t('development.stack_depth_index')</span> @t('development.stack_depth_heading')</span></div>
    <div class="bars r bars--w">
        <div><div class="bar__head"><span class="bar__label">@t('development.stack_bar_php_label')</span><span class="bar__val">@t('development.stack_bar_php_val')</span></div><div class="bar__track"><span class="bar__fill is-98"></span></div></div>
        <div><div class="bar__head"><span class="bar__label">@t('development.stack_bar_js_label')</span><span class="bar__val">@t('development.stack_bar_js_val')</span></div><div class="bar__track"><span class="bar__fill is-85"></span></div></div>
        <div><div class="bar__head"><span class="bar__label">@t('development.stack_bar_infra_label')</span><span class="bar__val">@t('development.stack_bar_infra_val')</span></div><div class="bar__track"><span class="bar__fill is-75"></span></div></div>
        <div><div class="bar__head"><span class="bar__label">@t('development.stack_bar_rust_label')</span><span class="bar__val">@t('development.stack_bar_rust_val')</span></div><div class="bar__track"><span class="bar__fill is-55"></span></div></div>
    </div>
</section>

<section class="section" aria-label="@t('development.uses_setup_label')">
    <div class="sec-head"><h2 class="r">@t('development.uses_section_heading')</h2><p class="r r--d1">@t('development.uses_lead')</p></div>
    <div class="uses">
        <div class="uses-group r">
            <span class="uses-group__label">@t('development.uses_group_editor')</span>
            <ul class="uses-list">
                <li><b>@t('development.uses_neovim_name')</b><span>@t('development.uses_neovim_desc')</span></li>
                <li><b>@t('development.uses_jetbrains_name')</b><span>@t('development.uses_jetbrains_desc')</span></li>
                <li><b>@t('development.uses_tmux_name')</b><span>@t('development.uses_tmux_desc')</span></li>
            </ul>
        </div>
        <div class="uses-group r r--d1">
            <span class="uses-group__label">@t('development.uses_group_hardware')</span>
            <ul class="uses-list">
                <li><b>@t('development.uses_workstation_name')</b><span>@t('development.uses_workstation_desc')</span></li>
                <li><b>@t('development.uses_keyboard_name')</b><span>@t('development.uses_keyboard_desc')</span></li>
                <li><b>@t('development.uses_monitors_name')</b><span>@t('development.uses_monitors_desc')</span></li>
            </ul>
        </div>
        <div class="uses-group r r--d2">
            <span class="uses-group__label">@t('development.uses_group_desk')</span>
            <ul class="uses-list">
                <li><b>@t('development.uses_camera_name')</b><span>@t('development.uses_camera_desc')</span></li>
                <li><b>@t('development.uses_audio_name')</b><span>@t('development.uses_audio_desc')</span></li>
            </ul>
        </div>
        <div class="uses-group r r--d3">
            <span class="uses-group__label">@t('development.uses_group_services')</span>
            <ul class="uses-list">
                <li><b>@t('development.uses_github_name')</b><span>@t('development.uses_github_desc')</span></li>
                <li><b>@t('development.uses_plausible_name')</b><span>@t('development.uses_plausible_desc')</span></li>
            </ul>
        </div>
    </div>
    <div class="hero__actions r u-mt-12">
        <a class="btn btn--primary" href="@route('quote')">@t('development.cta_estimate') <span class="btn__arrow">&#8594;</span></a>
        <a class="btn btn--secondary" href="@route('development/case-studies')">@t('development.cta_past_work')</a>
    </div>
</section>

@include('theme.partials.dev-further-reading')
@endsection
