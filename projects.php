<?php

require_once("../inc/util.inc");
require_once("projects.inc");
require_once("get_platforms.inc");

$is_login_page = true;

$x = "
<style>
  @media (min-width: 768px) {
      .mobile-only { display: none; }
      .desktop-only { display: block; }
  }
  @media (max-width: 767px) {
    .mobile-only { display: block; }
    .desktop-only { display: none; }
  }
</style>
";
page_head(tra("Choosing BOINC projects"), head_extra:$x);

echo sprintf("
<script src=\"wz_tooltip.js\"></script>
<p>
%s
<p>
%s:
<ul>
<li> %s
<li> %s
<li> %s
<li> %s
</ul>
<p>

%s
",
tra("BOINC is used by many projects.  You can participate in any number of these projects."),
tra('To decide whether to participate in a project, read its web site and consider'),
tra('Does the project clearly describe its goals?  Are these goals important and beneficial?'),
tra('Has the project published results in peer-reviewed journals or conferences?  See %1 a list of publications by BOINC projects %2.',
'<a href=pubs.php>',
'</a>'
),
tra('Do you trust the project to use proper security practices?'),
tra('Who owns the results of the computation?  Will they be freely available?  Will they belong to a company?'),
tra('The following projects are known to us at BOINC, and we believe their descriptions are accurate.')
);

echo "<p>For details about the memory, disk, and processing requirements of project apps, check out
<a href=https://wuprop.statseb.fr/results/ram.py>WUProp@Home</a>.";

function comp_name($p1, $p2) {
    return strcasecmp($p1->name, $p2->name);
}

function comp_area($p1, $p2) {
    if ($p1->area == $p2->area) {
        return strcasecmp($p1->name, $p2->name);
    }
    return $p1->area <=> $p2->area;
}

function desktop_list($areas, $sort) {
    // make a list of projects
    //
    $projects = null;
    foreach ($areas as $area) {
        $title = $area[0];
        $projs = $area[1];
        foreach ($projs as $p) {
            $p->category = $title;
            $projects[] = $p;
        }
    }
    usort($projects, $sort=="area"?'comp_area':'comp_name');
    start_table("table-striped");
    if ($sort=="area") {
        $name_title = sprintf(
            "<a title='%s' href=projects.php>%s</a>",
            tra('Sort by name'),
            tra('Name')
        );
        $cat_title = tra("Category");
    } else {
        $name_title = "Name";
        $cat_title = sprintf(
            "<a title='%s' href=projects.php?sort=area>%s</a>",
            tra('Sort by category'),
            tra('Category')
        );
    }
    row_heading_array(
        array(
            sprintf("%s <br><small>%s</small>",
                $name_title,
                tra('Mouse over for details; click to visit web site')
            ),
            $cat_title,
            tra("Area"),
            tra("Affiliation"),
            tra("Supported platforms"),
        ),
        null,
    );
    foreach ($projects as $p) {
        $img = "";
        if ($p->logo) {
            $img= "<img align=right vspace=4 hspace=4 src=images/$p->logo>";
        }
        $arg = sprintf(
            "$img <font size=.8em><b>%s:</b> $p->description <br> <b>%s:</b> $p->home<br><b>%s:</b> $p->area",
            tra("Goal"),
            tra("Sponsor"),
            tra("Area")
        );
        $arg = addslashes($arg);
        $x = "<a href=$p->web_url onmouseover=\"Tip('$arg', WIDTH, 600, FONTSIZE, '12px', BGCOLOR, '#eeddcc')\" onmouseout=\"UnTip()\">$p->name</a>";
        $home = $p->home;
        $category = $p->category;
        $area = $p->area;
        $master_url = $p->web_url;
        if (strlen($p->master_url)) {
            $master_url = $p->master_url;
        }
        $p = get_platform_icons($master_url, 40);
        if (!$p) {
            $p = tra("Unknown");
        } else {
            $p .= sprintf(
                "<br><a href=projects.php onmouseover=\"Tip('%s:<br>%s', WIDTH, 240, FONTSIZE, '12px', BGCOLOR, '#eeddcc')\" onmouseout=\"UnTip()\"><small>%s</small></a>",
                tra('Supported platforms'),
                get_platforms_string($master_url, false),
                tra('Details')
            );
        }
        table_row($x, $category, $area, $home, $p);
    }
    end_table();
}

function mobile_list($areas) {
    $projects = null;
    foreach ($areas as $area) {
        $title = $area[0];
        $projs = $area[1];
        foreach ($projs as $p) {
            $projects[] = $p;
        }
    }
    usort($projects, 'comp_name');
    start_table();
    row_heading_array(
        array(
            tra("Name"),
            tra("Area"),
            tra("Affiliation")
        )
    );
    foreach ($projects as $p) {
        $img = "";
        if ($p->logo) {
            $img= "<img align=right vspace=4 hspace=4 src=images/$p->logo>";
        }
        $arg = sprintf(
            "$img <font size=.8em><b>%s:</b> $p->description <br> <b>%s:</b> $p->home<br><b>%s:</b> $p->area",
            tra("Goal"),
            tra("Sponsor"),
            tra("Area")
        );
        $arg = addslashes($arg);
        $x = "<a href=$p->web_url onmouseover=\"Tip('$arg', WIDTH, 600, FONTSIZE, '12px', BGCOLOR, '#eeddcc')\" onmouseout=\"UnTip()\">$p->name</a>";
        $home = $p->home;
        $area = $p->area;
        $master_url = $p->web_url;
        if (strlen($p->master_url)) {
            $master_url = $p->master_url;
        }
        $p = get_platform_icons($master_url, 30);
        if (!$p) {
            $p = tra("Unknown");
        }
        table_row($x, $area, $home);
        echo "<tr><td colspan=99>$p</td></tr>";
        echo "<tr><td colspan=99><hr></td></tr>";
    }
    end_table();
}
$sort = @$_GET['sort'];
echo '<div class="desktop-only">
';
desktop_list($areas, $sort);
echo '</div>
<div class="mobile-only">
';
mobile_list($areas, $sort);
echo "</div>\n";
echo"
<p>
If you run a BOINC-based project
and would like it to be included on this list,
please <a href=vetting.php>read this</a>,
then <a href=https://github.com/BOINC/boinc/wiki/Contact-BOINC>contact us</a>.

";
page_tail();
?>
