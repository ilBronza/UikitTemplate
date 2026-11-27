<?php

namespace IlBronza\UikitTemplate;

use Auth;
use IlBronza\UikitTemplate\Helpers\RouteTitleTranslator;
use IlBronza\UikitTemplate\Helpers\HeadMetadata;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class UikitTemplate
{
	public ? string $h1 = null;
	public string $pageTitle;
	public array $bodyHtmlClasses = [];

    public array $fieldsGroupsNames = [];
    public array $customGetters = [];
    public array $relationsManagerNames = [];

    public function head(): HeadMetadata
    {
        return app(HeadMetadata::class);
    }

    public function getTemplateName()
    {
        return config('uikittemplate.template', 'uikit');
    }

    public function getColor(string $key): ?string
    {
        return config('uikittemplate.palette.' . $key);
    }

    public function addFieldsGroupsNames(string $name)
    {
        $this->fieldsGroupsNames[] = $name;
    }

    public function addCustomGetter(string $name)
    {
        $this->customGetters[] = $name;
    }

    public function addRelationsManagerNames(string $name)
    {
        $this->relationsManagerNames[] = $name;
    }

    public function getRelationsManagerNames() : array
    {
        return $this->relationsManagerNames;
    }

    public function getCustomGetters() : array
    {
        return $this->customGetters;
    }

    public function getFieldsGroupsNames() : array
    {
        return $this->fieldsGroupsNames;
    }

	public function getNavbars()
	{
		return collect();
	}

    public function getContainerClass()
    {
        return 'uk-padding-small ibcontainer';
    }

	public function addBodyHtmlClass(string $class)
	{
		$this->bodyHtmlClasses[] = $class;
	}

	public function getBodyHtmlClasses() : array
	{
		return $this->bodyHtmlClasses;
	}

    public function getBodyClass() : string
    {
		$userString = (! Auth::id()) ? 'guest' : 'user user' . Auth::id() . ' ' . Auth::user()->getRolesString();

		$standardClass = $userString . ' ' . Str::slug($this->getPageTitle()) . ' ' . static::getPageClass() . ' ' . static::getRouteNameClass();

	    $this->addBodyHtmlClass($standardClass);

		return implode(' ', $this->getBodyHtmlClasses());
    }

	static function getRouteNameClass() : ? string
	{
		if(! $route = request()->route())
			return null;

		if(! $routeName = $route->getName())
			return null;

		return Str::slug(str_replace('.', '-', $routeName));
	}

    static function getPageClass()
    {
        if(request()->ajax())
            return ;

        if(! request()->route())
            return ;

        if(! $routeName = request()->route()->getName())
            return ;

        $parameters = request()->route()->parameters();

        $routeParameters = [];

        foreach($parameters as $name => $parameter)
            if ($parameter instanceof Model)
                $routeParameters[$name] = method_exists($parameter, 'getName')
                    ? $parameter->getName()
                    : ($parameter->getAttribute('name') ?? $parameter->getRouteKey());
            else
                $routeParameters[$name] = $parameter;

        $key = 'pageClasses.' . $routeName;
        $translated = trans($key, $routeParameters);

        if($key == $translated)
            return null;

        $title = [$translated];

        foreach($parameters as $name => $parameter)
            if(is_object($parameter) && method_exists($parameter, 'getBrowserTitle'))
                if($_title = $parameter->getBrowserTitle())
                    $title[] = $_title;

        return implode(" | ", $title);
    }

    static function getTranslationKey() : string
    {
        return RouteTitleTranslator::getTranslationPrefix();
    }

	public function setPageTitle(string $title) : self
	{
		$this->pageTitle = $title;

		return $this;
	}

	public function setH1(string $h1) : self
	{
		$this->h1 = $h1;

		return $this;
	}

	public function getH1()
	{
		if($this->h1)
			return $this->h1;

		return $this->getPageTitle();
	}

    public function getPageTitle()
    {
        if(request()->ajax())
            return ;

		if(isset($this->pageTitle))
			return $this->pageTitle;

        if(! request()->route())
            return config('app.name');

		$route = request()->route();

		if(! $routeName = $route->getName())
			return config('app.name');

        $parameters = $route->parameters();

        $routeParameters = [];

        foreach($parameters as $name => $parameter)
            if ($parameter instanceof Model)
                $routeParameters[$name] = method_exists($parameter, 'getName')
                    ? $parameter->getName()
                    : ($parameter->getAttribute('name') ?? $parameter->getRouteKey());
            else
                $routeParameters[$name] = $parameter;

        $title = [RouteTitleTranslator::resolve($routeName, $routeParameters, $route)];

        foreach($parameters as $name => $parameter)
            if(is_object($parameter) && method_exists($parameter, 'getBrowserTitle'))
                if($_title = $parameter->getBrowserTitle())
                    if(! in_array($_title, $title))
                        $title[] = $_title;

        return implode(" | ", $title);
    }

    public function getViewFolderName()
    {
        return 'uikit';
    }

    public function getNavbarPositionClass(string $position = null)
    {
        if(! $position)
            return null;

        return "uk-navbar-{$position}";
    }

    public function getFlexWrapClass($type = 'wrap')
    {
        $result = ['uk-flex'];

        if($type == 'wrap')
            $result[] = 'uk-flex-wrap';

        if($type == 'reverse')
            $result[] = 'uk-flex-wrap-reverse';

        if($type == 'nowrap')
            $result[] = 'uk-flex-nowrap';

        if(in_array($type, ['stretch', 'between', 'around', 'top', 'middle', 'bottom']))
            $result[] = "uk-flex-wrap uk-flex-{$type}";

        return implode(" ", $result);
    }

    public function getWidthFullClass()
    {
        return 'uk-width-1-1';
    }

    public function getLogo() : array
    {
        return config('menu.logo');
    }

    public function getLogoUrl() : string
    {
        return $this->getLogo()['path'];
    }

    public function getAppName() : string
    {
        return config('app.name');
    }
}