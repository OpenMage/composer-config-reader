<?php declare(strict_types = 1);

$ignoreErrors = [];
$ignoreErrors[] = [
	'rawMessage' => 'Argument of an invalid type array<string, mixed>|null supplied for foreach, only iterables are supported.',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Argument of an invalid type stdClass supplied for foreach, only iterables are supported.',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Method Eloquent\\Composer\\Configuration\\ConfigurationReader::arrayize() return type has no value type specified in iterable type array.',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Method Eloquent\\Composer\\Configuration\\ConfigurationReader::createAuthors() has parameter $authors with no value type specified in iterable type array.',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Method Eloquent\\Composer\\Configuration\\ConfigurationReader::createAutoloadPsr() should return array<string, array<int, string>>|null but returns array<string, mixed>|null.',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Method Eloquent\\Composer\\Configuration\\ConfigurationReader::createRepositories() has invalid return type Eloquent\\Composer\\Configuration\\RepositoryInterface.',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Method Eloquent\\Composer\\Configuration\\ConfigurationReader::createRepositories() has parameter $repositories with no value type specified in iterable type array.',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Method Eloquent\\Composer\\Configuration\\ConfigurationReader::createRepositories() should return array<int, Eloquent\\Composer\\Configuration\\RepositoryInterface>|null but returns array<Eloquent\\Composer\\Configuration\\Element\\PackageRepository|Eloquent\\Composer\\Configuration\\Element\\PackagistRepository|Eloquent\\Composer\\Configuration\\Element\\Repository>|null.',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Method Eloquent\\Composer\\Configuration\\ConfigurationReader::createRepository() has invalid return type Eloquent\\Composer\\Configuration\\RepositoryInterface.',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Negated boolean expression is always true.',
	'identifier' => 'booleanNot.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'PHPDoc tag @return with type Eloquent\\Composer\\Configuration\\RepositoryInterface is not subtype of native type Eloquent\\Composer\\Configuration\\Element\\PackageRepository|Eloquent\\Composer\\Configuration\\Element\\PackagistRepository|Eloquent\\Composer\\Configuration\\Element\\Repository.',
	'identifier' => 'return.phpDocType',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'PHPDoc tag @throws with type Eloquent\\Composer\\Configuration\\Exception\\ConfigurationExceptionInterface is not subtype of Throwable',
	'identifier' => 'throws.notThrowable',
	'count' => 2,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $archive of method Eloquent\\Composer\\Configuration\\ConfigurationReader::createArchiveConfiguration() expects stdClass|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $authors of method Eloquent\\Composer\\Configuration\\ConfigurationReader::createAuthors() expects array|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $autoloadPsr of method Eloquent\\Composer\\Configuration\\ConfigurationReader::createAutoloadPsr() expects stdClass|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $config of method Eloquent\\Composer\\Configuration\\ConfigurationReader::createProjectConfiguration() expects stdClass|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $data of class Eloquent\\Composer\\Configuration\\ObjectAccess constructor expects stdClass, mixed given.',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $data of method Eloquent\\Composer\\Configuration\\ConfigurationReader::objectToArray() expects stdClass|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 10,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $email of class Eloquent\\Composer\\Configuration\\Element\\SupportInformation constructor expects string|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $exclude of class Eloquent\\Composer\\Configuration\\Element\\ArchiveConfiguration constructor expects array<int, string>|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $isEnabled of class Eloquent\\Composer\\Configuration\\Element\\PackagistRepository constructor expects bool, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $method of method Eloquent\\Composer\\Configuration\\ConfigurationReader::createInstallationMethod() expects stdClass|string|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $name of class Eloquent\\Composer\\Configuration\\Element\\Author constructor expects string, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $name of class Eloquent\\Composer\\Configuration\\Element\\Configuration constructor expects string|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $packageData of class Eloquent\\Composer\\Configuration\\Element\\PackageRepository constructor expects array, array<string, mixed>|null given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $policy of method Eloquent\\Composer\\Configuration\\ConfigurationReader::createVcsChangePolicy() expects string|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $processTimeout of class Eloquent\\Composer\\Configuration\\Element\\ProjectConfiguration constructor expects int|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $scripts of method Eloquent\\Composer\\Configuration\\ConfigurationReader::createScripts() expects stdClass|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $stability of method Eloquent\\Composer\\Configuration\\ConfigurationReader::createStability() expects string|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $support of method Eloquent\\Composer\\Configuration\\ConfigurationReader::createSupport() expects stdClass|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $time of method Eloquent\\Composer\\Configuration\\ConfigurationReader::createTime() expects string|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $type of class Eloquent\\Composer\\Configuration\\Element\\Repository constructor expects string, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #10 $cacheRepoDir of class Eloquent\\Composer\\Configuration\\Element\\ProjectConfiguration constructor expects string|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #11 $cacheVcsDir of class Eloquent\\Composer\\Configuration\\Element\\ProjectConfiguration constructor expects string|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #11 $dependencies of class Eloquent\\Composer\\Configuration\\Element\\Configuration constructor expects array<string, string>|null, array<string, mixed>|null given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #12 $cacheFilesTtl of class Eloquent\\Composer\\Configuration\\Element\\ProjectConfiguration constructor expects int|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #12 $devDependencies of class Eloquent\\Composer\\Configuration\\Element\\Configuration constructor expects array<string, string>|null, array<string, mixed>|null given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #13 $cacheFilesMaxsize of class Eloquent\\Composer\\Configuration\\Element\\ProjectConfiguration constructor expects int|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #13 $conflict of class Eloquent\\Composer\\Configuration\\Element\\Configuration constructor expects array<string, string>|null, array<string, mixed>|null given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #14 $prependAutoloader of class Eloquent\\Composer\\Configuration\\Element\\ProjectConfiguration constructor expects bool|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #14 $replace of class Eloquent\\Composer\\Configuration\\Element\\Configuration constructor expects array<string, string>|null, array<string, mixed>|null given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #15 $autoloaderSuffix of class Eloquent\\Composer\\Configuration\\Element\\ProjectConfiguration constructor expects string|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #15 $provide of class Eloquent\\Composer\\Configuration\\Element\\Configuration constructor expects array<string, string>|null, array<string, mixed>|null given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #16 $optimizeAutoloader of class Eloquent\\Composer\\Configuration\\Element\\ProjectConfiguration constructor expects bool|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #16 $suggest of class Eloquent\\Composer\\Configuration\\Element\\Configuration constructor expects array<string, string>|null, array<string, mixed>|null given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #17 $githubDomains of class Eloquent\\Composer\\Configuration\\Element\\ProjectConfiguration constructor expects array<int, string>|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #18 $notifyOnInstall of class Eloquent\\Composer\\Configuration\\Element\\ProjectConfiguration constructor expects bool|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #19 $autoloadClassmap of class Eloquent\\Composer\\Configuration\\Element\\Configuration constructor expects array<int, string>|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #2 $description of class Eloquent\\Composer\\Configuration\\Element\\Configuration constructor expects string|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #2 $email of class Eloquent\\Composer\\Configuration\\Element\\Author constructor expects string|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #2 $issues of class Eloquent\\Composer\\Configuration\\Element\\SupportInformation constructor expects string|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #2 $uri of class Eloquent\\Composer\\Configuration\\Element\\Repository constructor expects string|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #2 $useIncludePath of class Eloquent\\Composer\\Configuration\\Element\\ProjectConfiguration constructor expects bool|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #20 $autoloadFiles of class Eloquent\\Composer\\Configuration\\Element\\Configuration constructor expects array<int, string>|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #21 $includePath of class Eloquent\\Composer\\Configuration\\Element\\Configuration constructor expects array<int, string>|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #22 $targetDir of class Eloquent\\Composer\\Configuration\\Element\\Configuration constructor expects string|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #24 $preferStable of class Eloquent\\Composer\\Configuration\\Element\\Configuration constructor expects bool|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #25 $repositories of class Eloquent\\Composer\\Configuration\\Element\\Configuration constructor expects array<int, Eloquent\\Composer\\Configuration\\Element\\RepositoryInterface>|null, array<int, Eloquent\\Composer\\Configuration\\RepositoryInterface>|null given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #29 $bin of class Eloquent\\Composer\\Configuration\\Element\\Configuration constructor expects array<int, string>|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #3 $forum of class Eloquent\\Composer\\Configuration\\Element\\SupportInformation constructor expects string|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #3 $homepage of class Eloquent\\Composer\\Configuration\\Element\\Author constructor expects string|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #3 $version of class Eloquent\\Composer\\Configuration\\Element\\Configuration constructor expects string|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #4 $githubProtocols of class Eloquent\\Composer\\Configuration\\Element\\ProjectConfiguration constructor expects array<int, string>|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #4 $role of class Eloquent\\Composer\\Configuration\\Element\\Author constructor expects string|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #4 $type of class Eloquent\\Composer\\Configuration\\Element\\Configuration constructor expects string|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #4 $wiki of class Eloquent\\Composer\\Configuration\\Element\\SupportInformation constructor expects string|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #5 $githubOauth of class Eloquent\\Composer\\Configuration\\Element\\ProjectConfiguration constructor expects array<string, string>|null, array<string, mixed>|null given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #5 $irc of class Eloquent\\Composer\\Configuration\\Element\\SupportInformation constructor expects string|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #5 $keywords of class Eloquent\\Composer\\Configuration\\Element\\Configuration constructor expects array<int, string>|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #6 $homepage of class Eloquent\\Composer\\Configuration\\Element\\Configuration constructor expects string|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #6 $source of class Eloquent\\Composer\\Configuration\\Element\\SupportInformation constructor expects string|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #6 $vendorDir of class Eloquent\\Composer\\Configuration\\Element\\ProjectConfiguration constructor expects string|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #7 $binDir of class Eloquent\\Composer\\Configuration\\Element\\ProjectConfiguration constructor expects string|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #8 $cacheDir of class Eloquent\\Composer\\Configuration\\Element\\ProjectConfiguration constructor expects string|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #9 $cacheFilesDir of class Eloquent\\Composer\\Configuration\\Element\\ProjectConfiguration constructor expects string|null, mixed given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\ConfigurationReader::$validator (Eloquent\\Composer\\Configuration\\ConfigurationValidator|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationReader.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Method Eloquent\\Composer\\Configuration\\ConfigurationValidator::loadDefaultSchema() should return stdClass but returns mixed.',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationValidator.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'PHPDoc tag @throws with type Eloquent\\Composer\\Configuration\\Exception\\ConfigurationExceptionInterface is not subtype of Throwable',
	'identifier' => 'throws.notThrowable',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationValidator.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $json of function json_decode expects string, string|false given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationValidator.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\ConfigurationValidator::$schema (stdClass|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationValidator.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\ConfigurationValidator::$validator (JsonSchema\\Validator|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/ConfigurationValidator.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\AbstractRepository::$options (array|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/AbstractRepository.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\AbstractRepository::$options type has no value type specified in iterable type array.',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/AbstractRepository.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\AbstractRepository::$rawData has no type specified.',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/AbstractRepository.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\AbstractRepository::$type has no type specified.',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/AbstractRepository.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Method Eloquent\\Composer\\Configuration\\Element\\ArchiveConfiguration::__construct() has parameter $rawData with no type specified.',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ArchiveConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ArchiveConfiguration::$exclude (array|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ArchiveConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ArchiveConfiguration::$exclude type has no value type specified in iterable type array.',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ArchiveConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ArchiveConfiguration::$rawData has no type specified.',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ArchiveConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Call to an undefined static method Eloquent\\Composer\\Configuration\\Element\\Stability::STABLE().',
	'identifier' => 'staticMethod.notFound',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'PHPDoc tag @return with type array<int, string>|null is not subtype of native type array.',
	'identifier' => 'return.phpDocType',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$archive (Eloquent\\Composer\\Configuration\\Element\\ArchiveConfiguration|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$authors (array|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$authors type has no value type specified in iterable type array.',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$autoloadClassmap (array|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$autoloadClassmap type has no value type specified in iterable type array.',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$autoloadFiles (array|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$autoloadFiles type has no value type specified in iterable type array.',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$autoloadPsr0 (array|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$autoloadPsr0 type has no value type specified in iterable type array.',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$autoloadPsr4 (array|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$autoloadPsr4 type has no value type specified in iterable type array.',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$bin (array|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$bin type has no value type specified in iterable type array.',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$config (Eloquent\\Composer\\Configuration\\Element\\ProjectConfiguration|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$conflict (array|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$conflict type has no value type specified in iterable type array.',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$dependencies (array|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$dependencies type has no value type specified in iterable type array.',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$description has no type specified.',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$devDependencies (array|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$devDependencies type has no value type specified in iterable type array.',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$extra has no type specified.',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$homepage has no type specified.',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$includePath (array|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$includePath type has no value type specified in iterable type array.',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$keywords (array|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$keywords type has no value type specified in iterable type array.',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$license (array|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$license type has no value type specified in iterable type array.',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$name has no type specified.',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$preferStable has no type specified.',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$provide (array|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$provide type has no value type specified in iterable type array.',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$rawData has no type specified.',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$replace (array|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$replace type has no value type specified in iterable type array.',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$repositories (array|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$repositories type has no value type specified in iterable type array.',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$scripts (Eloquent\\Composer\\Configuration\\Element\\ScriptConfiguration|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$suggest (array|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$suggest type has no value type specified in iterable type array.',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$support (Eloquent\\Composer\\Configuration\\Element\\SupportInformation|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$targetDir has no type specified.',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$type has no type specified.',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\Configuration::$version has no type specified.',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/Configuration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Method Eloquent\\Composer\\Configuration\\Element\\PackageRepository::__construct() has parameter $packageData with no value type specified in iterable type array.',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/PackageRepository.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Method Eloquent\\Composer\\Configuration\\Element\\PackageRepository::packageData() return type has no value type specified in iterable type array.',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/PackageRepository.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Call to an undefined static method Eloquent\\Composer\\Configuration\\Element\\InstallationMethod::AUTO().',
	'identifier' => 'staticMethod.notFound',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ProjectConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Call to an undefined static method Eloquent\\Composer\\Configuration\\Element\\VcsChangePolicy::IGNORE().',
	'identifier' => 'staticMethod.notFound',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ProjectConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ProjectConfiguration::$autoloaderSuffix has no type specified.',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ProjectConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ProjectConfiguration::$binDir has no type specified.',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ProjectConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ProjectConfiguration::$cacheDir has no type specified.',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ProjectConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ProjectConfiguration::$cacheFilesDir has no type specified.',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ProjectConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ProjectConfiguration::$cacheFilesMaxsize has no type specified.',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ProjectConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ProjectConfiguration::$cacheFilesTtl has no type specified.',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ProjectConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ProjectConfiguration::$cacheRepoDir has no type specified.',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ProjectConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ProjectConfiguration::$cacheVcsDir has no type specified.',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ProjectConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ProjectConfiguration::$githubDomains (array|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ProjectConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ProjectConfiguration::$githubDomains type has no value type specified in iterable type array.',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ProjectConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ProjectConfiguration::$githubOauth (array|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ProjectConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ProjectConfiguration::$githubOauth type has no value type specified in iterable type array.',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ProjectConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ProjectConfiguration::$githubProtocols (array|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ProjectConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ProjectConfiguration::$githubProtocols type has no value type specified in iterable type array.',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ProjectConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ProjectConfiguration::$notifyOnInstall has no type specified.',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ProjectConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ProjectConfiguration::$optimizeAutoloader has no type specified.',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ProjectConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ProjectConfiguration::$preferredInstall has no type specified.',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ProjectConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ProjectConfiguration::$prependAutoloader has no type specified.',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ProjectConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ProjectConfiguration::$processTimeout has no type specified.',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ProjectConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ProjectConfiguration::$rawData has no type specified.',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ProjectConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ProjectConfiguration::$useIncludePath has no type specified.',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ProjectConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ProjectConfiguration::$vendorDir has no type specified.',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ProjectConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ScriptConfiguration::$postAutoloadDump (array|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ScriptConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ScriptConfiguration::$postAutoloadDump type has no value type specified in iterable type array.',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ScriptConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ScriptConfiguration::$postCreateProjectCmd (array|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ScriptConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ScriptConfiguration::$postCreateProjectCmd type has no value type specified in iterable type array.',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ScriptConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ScriptConfiguration::$postInstallCmd (array|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ScriptConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ScriptConfiguration::$postInstallCmd type has no value type specified in iterable type array.',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ScriptConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ScriptConfiguration::$postPackageInstall (array|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ScriptConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ScriptConfiguration::$postPackageInstall type has no value type specified in iterable type array.',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ScriptConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ScriptConfiguration::$postPackageUninstall (array|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ScriptConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ScriptConfiguration::$postPackageUninstall type has no value type specified in iterable type array.',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ScriptConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ScriptConfiguration::$postPackageUpdate (array|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ScriptConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ScriptConfiguration::$postPackageUpdate type has no value type specified in iterable type array.',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ScriptConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ScriptConfiguration::$postRootPackageInstall (array|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ScriptConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ScriptConfiguration::$postRootPackageInstall type has no value type specified in iterable type array.',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ScriptConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ScriptConfiguration::$postStatusCmd (array|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ScriptConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ScriptConfiguration::$postStatusCmd type has no value type specified in iterable type array.',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ScriptConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ScriptConfiguration::$postUpdateCmd (array|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ScriptConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ScriptConfiguration::$postUpdateCmd type has no value type specified in iterable type array.',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ScriptConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ScriptConfiguration::$preAutoloadDump (array|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ScriptConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ScriptConfiguration::$preAutoloadDump type has no value type specified in iterable type array.',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ScriptConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ScriptConfiguration::$preInstallCmd (array|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ScriptConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ScriptConfiguration::$preInstallCmd type has no value type specified in iterable type array.',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ScriptConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ScriptConfiguration::$prePackageInstall (array|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ScriptConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ScriptConfiguration::$prePackageInstall type has no value type specified in iterable type array.',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ScriptConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ScriptConfiguration::$prePackageUninstall (array|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ScriptConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ScriptConfiguration::$prePackageUninstall type has no value type specified in iterable type array.',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ScriptConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ScriptConfiguration::$prePackageUpdate (array|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ScriptConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ScriptConfiguration::$prePackageUpdate type has no value type specified in iterable type array.',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ScriptConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ScriptConfiguration::$preStatusCmd (array|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ScriptConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ScriptConfiguration::$preStatusCmd type has no value type specified in iterable type array.',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ScriptConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ScriptConfiguration::$preUpdateCmd (array|null) is never assigned null so it can be removed from the property type.',
	'identifier' => 'property.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ScriptConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ScriptConfiguration::$preUpdateCmd type has no value type specified in iterable type array.',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ScriptConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Property Eloquent\\Composer\\Configuration\\Element\\ScriptConfiguration::$rawData has no type specified.',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/src/Element/ScriptConfiguration.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Offset \'message\' does not exist on array<int, string>.',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/src/Exception/InvalidConfigurationException.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Offset \'property\' does not exist on array<int, string>.',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/src/Exception/InvalidConfigurationException.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Call to static method stubGlobal() on an unknown class Eloquent\\Phony\\Phpunit\\Phony.',
	'identifier' => 'class.notFound',
	'count' => 3,
	'path' => __DIR__ . '/test/bootstrap.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Variable $rawData might not be defined.',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/test/fixture/default-cache-path/expected.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Variable $rawData might not be defined.',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/test/fixture/disable-packagist/expected.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Variable $rawData might not be defined.',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/test/fixture/empty/expected.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Call to an undefined static method Eloquent\\Composer\\Configuration\\Element\\InstallationMethod::DIST().',
	'identifier' => 'staticMethod.notFound',
	'count' => 1,
	'path' => __DIR__ . '/test/fixture/full/expected.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Call to an undefined static method Eloquent\\Composer\\Configuration\\Element\\Stability::DEV().',
	'identifier' => 'staticMethod.notFound',
	'count' => 1,
	'path' => __DIR__ . '/test/fixture/full/expected.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Call to an undefined static method Eloquent\\Composer\\Configuration\\Element\\VcsChangePolicy::DISCARD().',
	'identifier' => 'staticMethod.notFound',
	'count' => 1,
	'path' => __DIR__ . '/test/fixture/full/expected.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Call to static method parse() on an unknown class Carbon\\Carbon.',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/test/fixture/full/expected.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Variable $rawData might not be defined.',
	'identifier' => 'variable.undefined',
	'count' => 13,
	'path' => __DIR__ . '/test/fixture/full/expected.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Call to an undefined static method Eloquent\\Composer\\Configuration\\Element\\InstallationMethod::AUTO().',
	'identifier' => 'staticMethod.notFound',
	'count' => 1,
	'path' => __DIR__ . '/test/fixture/preferred-install-map/expected.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Call to an undefined static method Eloquent\\Composer\\Configuration\\Element\\InstallationMethod::DIST().',
	'identifier' => 'staticMethod.notFound',
	'count' => 2,
	'path' => __DIR__ . '/test/fixture/preferred-install-map/expected.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Call to an undefined static method Eloquent\\Composer\\Configuration\\Element\\InstallationMethod::SOURCE().',
	'identifier' => 'staticMethod.notFound',
	'count' => 1,
	'path' => __DIR__ . '/test/fixture/preferred-install-map/expected.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Variable $rawData might not be defined.',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/test/fixture/preferred-install-map/expected.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Call to an undefined static method Eloquent\\Composer\\Configuration\\Element\\InstallationMethod::AUTO().',
	'identifier' => 'staticMethod.notFound',
	'count' => 1,
	'path' => __DIR__ . '/test/suite/Element/ProjectConfigurationTest.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Call to an undefined static method Eloquent\\Composer\\Configuration\\Element\\InstallationMethod::DIST().',
	'identifier' => 'staticMethod.notFound',
	'count' => 2,
	'path' => __DIR__ . '/test/suite/Element/ProjectConfigurationTest.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Call to an undefined static method Eloquent\\Composer\\Configuration\\Element\\VcsChangePolicy::IGNORE().',
	'identifier' => 'staticMethod.notFound',
	'count' => 1,
	'path' => __DIR__ . '/test/suite/Element/ProjectConfigurationTest.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Call to an undefined static method Eloquent\\Composer\\Configuration\\Element\\VcsChangePolicy::STASH().',
	'identifier' => 'staticMethod.notFound',
	'count' => 2,
	'path' => __DIR__ . '/test/suite/Element/ProjectConfigurationTest.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Call to an undefined static method Eloquent\\Composer\\Configuration\\Element\\Stability::ALPHA().',
	'identifier' => 'staticMethod.notFound',
	'count' => 1,
	'path' => __DIR__ . '/test/suite/Element/StabilityTest.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Call to an undefined static method Eloquent\\Composer\\Configuration\\Element\\Stability::BETA().',
	'identifier' => 'staticMethod.notFound',
	'count' => 1,
	'path' => __DIR__ . '/test/suite/Element/StabilityTest.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Call to an undefined static method Eloquent\\Composer\\Configuration\\Element\\Stability::DEV().',
	'identifier' => 'staticMethod.notFound',
	'count' => 1,
	'path' => __DIR__ . '/test/suite/Element/StabilityTest.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Call to an undefined static method Eloquent\\Composer\\Configuration\\Element\\Stability::RC().',
	'identifier' => 'staticMethod.notFound',
	'count' => 1,
	'path' => __DIR__ . '/test/suite/Element/StabilityTest.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Call to an undefined static method Eloquent\\Composer\\Configuration\\Element\\Stability::STABLE().',
	'identifier' => 'staticMethod.notFound',
	'count' => 1,
	'path' => __DIR__ . '/test/suite/Element/StabilityTest.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $expected of static method PHPUnit\\Framework\\Assert::assertSame() contains unresolvable type.',
	'identifier' => 'argument.unresolvableType',
	'count' => 1,
	'path' => __DIR__ . '/test/suite/Element/StabilityTest.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #1 $errors of class Eloquent\\Composer\\Configuration\\Exception\\InvalidConfigurationException constructor expects array<int, array<int, string>>, array<int, array<string, string>> given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/test/suite/Exception/InvalidConfigurationExceptionTest.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Method Eloquent\\Composer\\Configuration\\Exception\\InvalidJsonExceptionTest::exceptionData() return type has no value type specified in iterable type array.',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/test/suite/Exception/InvalidJsonExceptionTest.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Parameter #2 $jsonErrorCode of class Eloquent\\Composer\\Configuration\\Exception\\InvalidJsonException constructor expects int, int|string given.',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/test/suite/Exception/InvalidJsonExceptionTest.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Access to an undefined property Eloquent\\Composer\\Configuration\\ObjectAccessTest::$objectAccess.',
	'identifier' => 'property.notFound',
	'count' => 9,
	'path' => __DIR__ . '/test/suite/ObjectAccessTest.php',
];
$ignoreErrors[] = [
	'rawMessage' => 'Access to private property $data of parent class PHPUnit\\Framework\\TestCase.',
	'identifier' => 'property.private',
	'count' => 2,
	'path' => __DIR__ . '/test/suite/ObjectAccessTest.php',
];

return ['parameters' => ['ignoreErrors' => $ignoreErrors]];
