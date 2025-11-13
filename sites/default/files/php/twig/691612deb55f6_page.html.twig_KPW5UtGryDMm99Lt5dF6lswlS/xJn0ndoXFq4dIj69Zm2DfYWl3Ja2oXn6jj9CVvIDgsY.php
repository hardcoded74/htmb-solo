<?php

use Twig\Environment;
use Twig\Error\LoaderError;
use Twig\Error\RuntimeError;
use Twig\Extension\CoreExtension;
use Twig\Extension\SandboxExtension;
use Twig\Markup;
use Twig\Sandbox\SecurityError;
use Twig\Sandbox\SecurityNotAllowedTagError;
use Twig\Sandbox\SecurityNotAllowedFilterError;
use Twig\Sandbox\SecurityNotAllowedFunctionError;
use Twig\Source;
use Twig\Template;
use Twig\TemplateWrapper;

/* themes/custom/solo_subtheme/templates/page.html.twig */
class __TwigTemplate_e70a338c075be8ac7f9e3185799edec5 extends Template
{
    private Source $source;
    /**
     * @var array<string, Template>
     */
    private array $macros = [];

    public function __construct(Environment $env)
    {
        parent::__construct($env);

        $this->source = $this->getSourceContext();

        $this->parent = false;

        $this->blocks = [
        ];
        $this->sandbox = $this->extensions[SandboxExtension::class];
        $this->checkSecurity();
    }

    protected function doDisplay(array $context, array $blocks = []): iterable
    {
        $macros = $this->macros;
        // line 7
        yield "
";
        // line 8
        $context["svg_bars"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 9
            yield "  ";
            yield from $this->load("@solo/partials/svg/_svg-bars.html.twig", 9)->unwrap()->yield($context);
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 11
        $context["svg_search"] = ('' === $tmp = \Twig\Extension\CoreExtension::captureOutput((function () use (&$context, $macros, $blocks) {
            // line 12
            yield "  ";
            yield from $this->load("@solo/partials/svg/_svg-search.html.twig", 12)->unwrap()->yield($context);
            yield from [];
        })())) ? '' : new Markup($tmp, $this->env->getCharset());
        // line 14
        yield "
<!-- Start: Page Wrapper -->
";
        // line 16
        $context["page_wrapper_classes"] = (((((((((((((("page-wrapper" . (((($tmp =         // line 17
($context["site_width_class"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ((" " . ($context["site_width_class"] ?? null))) : (""))) . (((($tmp =         // line 18
($context["site_global_breakpoints"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ((" " . ($context["site_global_breakpoints"] ?? null))) : (""))) . (((($tmp =         // line 19
($context["site_menu_breakpoints"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ((" " . ($context["site_menu_breakpoints"] ?? null))) : (""))) . (((($tmp =         // line 20
($context["site_pagetitle_google_font"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ((" " . ($context["site_pagetitle_google_font"] ?? null))) : (""))) . (((($tmp =         // line 21
($context["site_pagetitle_animate_on"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ((" " . ($context["site_pagetitle_animate_on"] ?? null))) : (""))) . (((($tmp =         // line 22
($context["site_pagetitle_center"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ((" " . ($context["site_pagetitle_center"] ?? null))) : (""))) . (((($tmp =         // line 23
($context["title_size_l"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ((" " . ($context["title_size_l"] ?? null))) : (""))) . (((($tmp =         // line 24
($context["title_size_s"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ((" " . ($context["title_size_s"] ?? null))) : (""))) . (((($tmp =         // line 25
($context["classes_page_wrapper"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? ((" " . ($context["classes_page_wrapper"] ?? null))) : (""))) . (((($tmp =         // line 26
($context["opacity_page_wrapper"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (" solo__fade-in") : (""))) . (((($tmp =         // line 27
($context["site_breadcrumb_scroll"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (" solo__bc-scroll") : (""))) . (((($tmp =         // line 28
($context["site_regions_collapse_order"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (" solo__collapse-order") : (""))) . (((($tmp =         // line 29
($context["site_flip_header_menu"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (" menu-flipped") : (""))) . (((($tmp =         // line 30
($context["site_inline_items_on"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) ? (" solo__inline-items") : ("")));
        // line 32
        yield "
<div id=\"page-wrapper\" class=\"";
        // line 33
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["page_wrapper_classes"] ?? null), "html", null, true);
        yield "\" ";
        yield $this->extensions['Drupal\Core\Template\TwigExtension']->escapeFilter($this->env, ($context["attributes_page_wrapper"] ?? null), "html", null, true);
        yield ">

  ";
        // line 35
        if ((($context["site_regions_highlighted_disable"] ?? null) == 0)) {
            // line 36
            yield "    ";
            yield from $this->load("@solo/partials/_highlighted.html.twig", 36)->unwrap()->yield($context);
            // line 37
            yield "  ";
        }
        // line 38
        yield "  ";
        if (((($context["site_regions_highlighted_disable"] ?? null) == 1) && ($context["is_front"] ?? null))) {
            // line 39
            yield "    ";
            yield from $this->load("@solo/partials/_highlighted.html.twig", 39)->unwrap()->yield($context);
            // line 40
            yield "  ";
        }
        // line 41
        yield "  ";
        if (((($context["site_regions_highlighted_disable"] ?? null) == 2) &&  !($context["is_front"] ?? null))) {
            // line 42
            yield "    ";
            yield from $this->load("@solo/partials/_highlighted.html.twig", 42)->unwrap()->yield($context);
            // line 43
            yield "  ";
        }
        // line 44
        yield "
  ";
        // line 45
        yield from $this->load("@solo/partials/_primary-sidebar-menu.html.twig", 45)->unwrap()->yield($context);
        // line 46
        yield "  ";
        yield from $this->load("@solo/partials/_fixed-search-block.html.twig", 46)->unwrap()->yield($context);
        // line 47
        yield "  ";
        yield from $this->load("@solo/partials/_popup-login-block.html.twig", 47)->unwrap()->yield($context);
        // line 48
        yield "
  ";
        // line 49
        if ((($tmp = ($context["site_flip_header_menu"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 50
            yield "    ";
            yield from $this->load("@solo/partials/_primary-menu.html.twig", 50)->unwrap()->yield($context);
            // line 51
            yield "    ";
            yield from $this->load("@solo/partials/_header.html.twig", 51)->unwrap()->yield($context);
            // line 52
            yield "  ";
        } else {
            // line 53
            yield "    ";
            yield from $this->load("@solo/partials/_header.html.twig", 53)->unwrap()->yield($context);
            // line 54
            yield "    ";
            yield from $this->load("@solo/partials/_primary-menu.html.twig", 54)->unwrap()->yield($context);
            // line 55
            yield "  ";
        }
        // line 56
        yield "
  ";
        // line 60
        yield "  <a href=\"/selene/dashboard\" class=\"selene-dock selene-status-pill\">
    <span class=\"selene-light\" aria-hidden=\"true\"></span>
    <span class=\"selene-label\">
      ";
        // line 63
        if ((($tmp = ($context["logged_in"] ?? null)) && $tmp instanceof Markup ? (string) $tmp : $tmp)) {
            // line 64
            yield "        Selene Online
      ";
        } else {
            // line 66
            yield "        Selene Offline
      ";
        }
        // line 68
        yield "    </span>
  </a>
  ";
        // line 71
        yield "
  ";
        // line 72
        if ((($context["site_regions_welcome_disable"] ?? null) == 0)) {
            // line 73
            yield "    ";
            yield from $this->load("@solo/partials/_welcome-text.html.twig", 73)->unwrap()->yield($context);
            // line 74
            yield "  ";
        }
        // line 75
        yield "  ";
        if (((($context["site_regions_welcome_disable"] ?? null) == 1) && ($context["is_front"] ?? null))) {
            // line 76
            yield "    ";
            yield from $this->load("@solo/partials/_welcome-text.html.twig", 76)->unwrap()->yield($context);
            // line 77
            yield "  ";
        }
        // line 78
        yield "  ";
        if (((($context["site_regions_welcome_disable"] ?? null) == 2) &&  !($context["is_front"] ?? null))) {
            // line 79
            yield "    ";
            yield from $this->load("@solo/partials/_welcome-text.html.twig", 79)->unwrap()->yield($context);
            // line 80
            yield "  ";
        }
        // line 81
        yield "
  ";
        // line 82
        if ((($context["site_regions_top_disable"] ?? null) == 0)) {
            // line 83
            yield "    ";
            yield from $this->load("@solo/partials/_top-regions.html.twig", 83)->unwrap()->yield($context);
            // line 84
            yield "  ";
        }
        // line 85
        yield "  ";
        if (((($context["site_regions_top_disable"] ?? null) == 1) && ($context["is_front"] ?? null))) {
            // line 86
            yield "    ";
            yield from $this->load("@solo/partials/_top-regions.html.twig", 86)->unwrap()->yield($context);
            // line 87
            yield "  ";
        }
        // line 88
        yield "  ";
        if (((($context["site_regions_top_disable"] ?? null) == 2) &&  !($context["is_front"] ?? null))) {
            // line 89
            yield "    ";
            yield from $this->load("@solo/partials/_top-regions.html.twig", 89)->unwrap()->yield($context);
            // line 90
            yield "  ";
        }
        // line 91
        yield "
  ";
        // line 92
        yield from $this->load("@solo/partials/_system-messages.html.twig", 92)->unwrap()->yield($context);
        // line 93
        yield "  ";
        yield from $this->load("@solo/partials/_page-title.html.twig", 93)->unwrap()->yield($context);
        // line 94
        yield "  ";
        yield from $this->load("@solo/partials/_breadcrumb.html.twig", 94)->unwrap()->yield($context);
        // line 95
        yield "  ";
        yield from $this->load("@solo/partials/_main-regions.html.twig", 95)->unwrap()->yield($context);
        // line 96
        yield "
  ";
        // line 97
        if ((($context["site_regions_bottom_disable"] ?? null) == 0)) {
            // line 98
            yield "    ";
            yield from $this->load("@solo/partials/_bottom-regions.html.twig", 98)->unwrap()->yield($context);
            // line 99
            yield "  ";
        }
        // line 100
        yield "  ";
        if (((($context["site_regions_bottom_disable"] ?? null) == 1) && ($context["is_front"] ?? null))) {
            // line 101
            yield "    ";
            yield from $this->load("@solo/partials/_bottom-regions.html.twig", 101)->unwrap()->yield($context);
            // line 102
            yield "  ";
        }
        // line 103
        yield "  ";
        if (((($context["site_regions_bottom_disable"] ?? null) == 2) &&  !($context["is_front"] ?? null))) {
            // line 104
            yield "    ";
            yield from $this->load("@solo/partials/_bottom-regions.html.twig", 104)->unwrap()->yield($context);
            // line 105
            yield "  ";
        }
        // line 106
        yield "
  ";
        // line 107
        if ((($context["site_regions_footer_disable"] ?? null) == 0)) {
            // line 108
            yield "    ";
            yield from $this->load("@solo/partials/_footer-regions.html.twig", 108)->unwrap()->yield($context);
            // line 109
            yield "  ";
        }
        // line 110
        yield "  ";
        if (((($context["site_regions_footer_disable"] ?? null) == 1) && ($context["is_front"] ?? null))) {
            // line 111
            yield "    ";
            yield from $this->load("@solo/partials/_footer-regions.html.twig", 111)->unwrap()->yield($context);
            // line 112
            yield "  ";
        }
        // line 113
        yield "  ";
        if (((($context["site_regions_footer_disable"] ?? null) == 2) &&  !($context["is_front"] ?? null))) {
            // line 114
            yield "    ";
            yield from $this->load("@solo/partials/_footer-regions.html.twig", 114)->unwrap()->yield($context);
            // line 115
            yield "  ";
        }
        // line 116
        yield "
  ";
        // line 117
        yield from $this->load("@solo/partials/_footer-menu.html.twig", 117)->unwrap()->yield($context);
        // line 118
        yield "  ";
        yield from $this->load("@solo/partials/_copyright.html.twig", 118)->unwrap()->yield($context);
        // line 119
        yield "
</div>
<!-- End: Page Wrapper -->
";
        $this->env->getExtension('\Drupal\Core\Template\TwigExtension')
            ->checkDeprecations($context, ["site_width_class", "site_global_breakpoints", "site_menu_breakpoints", "site_pagetitle_google_font", "site_pagetitle_animate_on", "site_pagetitle_center", "title_size_l", "title_size_s", "classes_page_wrapper", "opacity_page_wrapper", "site_breadcrumb_scroll", "site_regions_collapse_order", "site_flip_header_menu", "site_inline_items_on", "attributes_page_wrapper", "site_regions_highlighted_disable", "is_front", "logged_in", "site_regions_welcome_disable", "site_regions_top_disable", "site_regions_bottom_disable", "site_regions_footer_disable"]);        yield from [];
    }

    /**
     * @codeCoverageIgnore
     */
    public function getTemplateName(): string
    {
        return "themes/custom/solo_subtheme/templates/page.html.twig";
    }

    /**
     * @codeCoverageIgnore
     */
    public function isTraitable(): bool
    {
        return false;
    }

    /**
     * @codeCoverageIgnore
     */
    public function getDebugInfo(): array
    {
        return array (  311 => 119,  308 => 118,  306 => 117,  303 => 116,  300 => 115,  297 => 114,  294 => 113,  291 => 112,  288 => 111,  285 => 110,  282 => 109,  279 => 108,  277 => 107,  274 => 106,  271 => 105,  268 => 104,  265 => 103,  262 => 102,  259 => 101,  256 => 100,  253 => 99,  250 => 98,  248 => 97,  245 => 96,  242 => 95,  239 => 94,  236 => 93,  234 => 92,  231 => 91,  228 => 90,  225 => 89,  222 => 88,  219 => 87,  216 => 86,  213 => 85,  210 => 84,  207 => 83,  205 => 82,  202 => 81,  199 => 80,  196 => 79,  193 => 78,  190 => 77,  187 => 76,  184 => 75,  181 => 74,  178 => 73,  176 => 72,  173 => 71,  169 => 68,  165 => 66,  161 => 64,  159 => 63,  154 => 60,  151 => 56,  148 => 55,  145 => 54,  142 => 53,  139 => 52,  136 => 51,  133 => 50,  131 => 49,  128 => 48,  125 => 47,  122 => 46,  120 => 45,  117 => 44,  114 => 43,  111 => 42,  108 => 41,  105 => 40,  102 => 39,  99 => 38,  96 => 37,  93 => 36,  91 => 35,  84 => 33,  81 => 32,  79 => 30,  78 => 29,  77 => 28,  76 => 27,  75 => 26,  74 => 25,  73 => 24,  72 => 23,  71 => 22,  70 => 21,  69 => 20,  68 => 19,  67 => 18,  66 => 17,  65 => 16,  61 => 14,  56 => 12,  54 => 11,  49 => 9,  47 => 8,  44 => 7,);
    }

    public function getSourceContext(): Source
    {
        return new Source("", "themes/custom/solo_subtheme/templates/page.html.twig", "/home/tempheyt/heythatsmybot.com/web/themes/custom/solo_subtheme/templates/page.html.twig");
    }
    
    public function checkSecurity()
    {
        static $tags = ["set" => 8, "include" => 9, "if" => 35];
        static $filters = ["escape" => 33];
        static $functions = [];

        try {
            $this->sandbox->checkSecurity(
                ['set', 'include', 'if'],
                ['escape'],
                [],
                $this->source
            );
        } catch (SecurityError $e) {
            $e->setSourceContext($this->source);

            if ($e instanceof SecurityNotAllowedTagError && isset($tags[$e->getTagName()])) {
                $e->setTemplateLine($tags[$e->getTagName()]);
            } elseif ($e instanceof SecurityNotAllowedFilterError && isset($filters[$e->getFilterName()])) {
                $e->setTemplateLine($filters[$e->getFilterName()]);
            } elseif ($e instanceof SecurityNotAllowedFunctionError && isset($functions[$e->getFunctionName()])) {
                $e->setTemplateLine($functions[$e->getFunctionName()]);
            }

            throw $e;
        }

    }
}
