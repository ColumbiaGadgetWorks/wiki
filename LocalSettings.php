<?php
# Documentation for configuration settings may be found at:
# https://www.mediawiki.org/wiki/Manual:Configuration_settings

# Protect against web entry
if ( !defined( 'MEDIAWIKI' ) ) {
	exit;
}

if ( ! defined( 'STDERR' ) ) {
  define( 'STDERR', fopen( 'php://stderr', 'wb' ) );
}

$envVariables = [];

$envVariables['DATABASE_HOST'] = getenv('DATABASE_HOST');
$envVariables['DATABASE_NAME'] = getenv('DATABASE_NAME');
$envVariables['WIKI_DB_APP_USER'] = getenv('WIKI_DB_APP_USER');
$envVariables['WIKI_DB_APP_PASSWORD'] = getenv('WIKI_DB_APP_PASSWORD');
$envVariables['WIKI_DB_SCHEMA_USER'] = getenv('WIKI_DB_SCHEMA_USER');
$envVariables['WIKI_DB_SCHEMA_PASSWORD'] = getenv('WIKI_DB_SCHEMA_PASSWORD');
$envVariables['WIKI_URL'] = getenv('WIKI_URL');
$envVariables['WIKI_SECRET_KEY'] = getenv('WIKI_SECRET_KEY');
$envVariables['WIKI_SESSION_SECRET'] = getenv('WIKI_SESSION_SECRET');

$missingEnvVariables = implode(', ', array_keys($envVariables, false, true));

if (strlen($missingEnvVariables)) {
  fwrite(STDERR, "FAIL: One or more required environment variables are missing.\n");
  fwrite(STDERR, "  Missing variables are: {$missingEnvVariables}\n");
  exit(1);
}

## Uncomment this to disable output compression
# $wgDisableOutputCompression = true;

$wgSitename = "ColumbiaGadgetWiki";

## The URL base path to the directory containing the wiki;
## defaults for all runtime URL paths are based off of this.
## For more information on customizing the URLs
## (like /w/index.php/Page_title to /wiki/Page_title) please see:
## https://www.mediawiki.org/wiki/Manual:Short_URL
$wgScriptPath = "";

## The protocol and server name to use in fully-qualified URLs
$wgServer = $envVariables['WIKI_URL'];

## The URL path to static resources (images, scripts, etc.)
$wgResourceBasePath = $wgScriptPath;

$wgFavicon = "$wgResourceBasePath/resources/assets/favicon.ico";

## The URL paths to the logo.  Make sure you change this from the default,
## or else you'll overwrite your logo when you upgrade!
$wgLogos = [
	'1x' => "$wgResourceBasePath/resources/assets/Cgw-logo-1x.png",
	'1.5x' => "$wgResourceBasePath/resources/assets/Cgw-logo-1.5x.png",
	'icon' => "$wgResourceBasePath/resources/assets/Cgw-logo-icon.png",
];

## UPO means: this is also a user preference option

$wgEnableEmail = false;
$wgEnableUserEmail = true; # UPO

$wgEmergencyContact = "";
$wgPasswordSender = "";

$wgEnotifUserTalk = false; # UPO
$wgEnotifWatchlist = false; # UPO
$wgEmailAuthentication = true;

## Database settings
$wgDBtype = "mysql";
$wgDBserver = $envVariables['DATABASE_HOST'];
$wgDBname = $envVariables['DATABASE_NAME'];
$wgDBadminuser = $envVariables['WIKI_DB_SCHEMA_USER'];
$wgDBadminpassword = $envVariables['WIKI_DB_SCHEMA_PASSWORD'];
$wgDBuser = $envVariables['WIKI_DB_APP_USER'];
$wgDBpassword = $envVariables['WIKI_DB_APP_PASSWORD'];

# MySQL specific settings
$wgDBprefix = "";
$wgDBssl = false;

# MySQL table options to use during installation or update
$wgDBTableOptions = "ENGINE=InnoDB, DEFAULT CHARSET=binary";

# Shared database table
# This has no effect unless $wgSharedDB is also set.
$wgSharedTables[] = "actor";

## Shared memory settings
$wgMainCacheType = CACHE_ACCEL;
$wgMemCachedServers = [];

## To enable image uploads, make sure the 'images' directory
## is writable, then set this to true:
$wgEnableUploads = true;
$wgUploadSizeWarning = 1024 * 1024 * 100;
$wgMaxUploadSize = 1024 * 1024 * 100;
$wgUseImageMagick = true;
$wgImageMagickConvertCommand = "/usr/bin/convert";

# InstantCommons allows wiki to use images from https://commons.wikimedia.org
$wgUseInstantCommons = false;

# Periodically send a pingback to https://www.mediawiki.org/ with basic data
# about this MediaWiki instance. The Wikimedia Foundation shares this data
# with MediaWiki developers to help guide future development efforts.
$wgPingback = true;

# Site language code, should be one of the list in ./includes/languages/data/Names.php
$wgLanguageCode = "en";

# Time zone
$wgLocaltimezone = "America/Chicago";

## Set $wgCacheDirectory to a writable directory on the web server
## to make your wiki go slightly faster. The directory should not
## be publicly accessible from the web.
#$wgCacheDirectory = "$IP/cache";

$wgSecretKey = $envVariables['WIKI_SECRET_KEY'];
$wgSessionSecret = $envVariables['WIKI_SESSION_SECRET'];

# Changing this will log out all existing sessions.
$wgAuthenticationTokenVersion = "2";

## For attaching licensing metadata to pages, and displaying an
## appropriate copyright notice / icon. GNU Free Documentation
## License and Creative Commons licenses are supported so far.
$wgRightsPage = ""; # Set to the title of a wiki page that describes your license/copyright
$wgRightsUrl = "https://creativecommons.org/publicdomain/zero/1.0/";
$wgRightsText = "Creative Commons Zero (Public Domain)";
$wgRightsIcon = "$wgResourceBasePath/resources/assets/licenses/cc-0.png";

# Path to the GNU diff3 utility. Used for conflict resolution.
$wgDiff3 = "/usr/bin/diff3";

## Default skin: you can change the default skin. Use the internal symbolic
## names, e.g. 'vector' or 'monobook':
$wgDefaultSkin = "vector";

# Enabled skins.
# The following skins were automatically enabled:
wfLoadSkin( 'Vector' );

# Enabled extensions. Most of the extensions are enabled by adding
# wfLoadExtension( 'ExtensionName' );
# to LocalSettings.php. Check specific extension documentation for more details.
# The following extensions were automatically enabled:

wfLoadExtension( 'DarkMode' );
wfLoadExtension( 'SyntaxHighlight_GeSHi' );
wfLoadExtension( 'WikiEditor' );
wfLoadExtension( 'ParserFunctions' );
$wgPFEnableStringFunctions = true;

# Add more configuration options below.

## Sign-in with a CGW account (authentik, OpenID Connect).
## Only active when WIKI_OIDC_ISSUER, WIKI_OIDC_CLIENT_ID and WIKI_OIDC_CLIENT_SECRET are all set,
## so the image keeps working unchanged without them. Reading and editing rules are not touched:
## anyone can still read and edit without logging in, and local wiki accounts keep working.
$wikiOidc = [
  'issuer' => getenv('WIKI_OIDC_ISSUER'),
  'clientID' => getenv('WIKI_OIDC_CLIENT_ID'),
  'secret' => getenv('WIKI_OIDC_CLIENT_SECRET'),
];
if ( $wikiOidc['issuer'] && $wikiOidc['clientID'] && $wikiOidc['secret'] ) {
  wfLoadExtension( 'PluggableAuth' );
  wfLoadExtension( 'OpenIDConnect' );

  # Keep the normal username/password login next to the CGW button.
  $wgPluggableAuth_EnableLocalLogin = true;
  $wgPluggableAuth_EnableAutoLogin = false;

  # The first CGW sign-in takes over an existing wiki account with the same email.
  # Safe because authentik invitations lock each person's email.
  $wgOpenIDConnect_MigrateUsersByEmail = true;

  # The array key is the button label on Special:UserLogin.
  $wgPluggableAuth_Config['Log in with CGW account'] = [
    'plugin' => 'OpenIDConnect',
    'data' => [
      'providerURL' => $wikiOidc['issuer'],
      'clientID' => $wikiOidc['clientID'],
      'clientsecret' => $wikiOidc['secret'],
      'scope' => [ 'openid', 'profile', 'email' ],
    ],
    # Members of the authentik group cgw-wiki-admin are wiki admins. Checked at every CGW sign-in:
    # leaving the group removes these rights at the next sign-in.
    'groupsyncs' => [
      'cgw-wiki-admin' => [
        'type' => 'mapped',
        'map' => [
          'sysop' => [ 'groups' => 'cgw-wiki-admin' ],
          'bureaucrat' => [ 'groups' => 'cgw-wiki-admin' ],
          'interface-admin' => [ 'groups' => 'cgw-wiki-admin' ],
        ],
      ],
    ],
  ];
}
unset( $wikiOidc );
