<?php
declare(strict_types=1);

namespace CeusMedia\DocCreator\Tests\Core;

use CeusMedia\DocCreator\Core\Configuration;
use PHPUnit\Framework\Attributes\CoversClass;
use PHPUnit\Framework\TestCase;

#[CoversClass(Configuration::class)]
final class ConfigurationTest extends TestCase
{
	private function createConfiguration(): Configuration
	{
		return new Configuration(dirname(__DIR__, 2).'/util/doc.xml');
	}

	public function testReadsVerbosityAndConfiguredPaths(): void
	{
		$configuration = $this->createConfiguration();
		$project = $configuration->getProjects()[0];
		$builder = $configuration->getBuilders()[0];

		self::assertTrue($configuration->getVerbose());
		self::assertFalse($configuration->getTrace());
		self::assertNull($configuration->getVerbose('missing'));
		self::assertSame('src/', $configuration->getProjectPath($project));
		self::assertSame('doc/API/', $configuration->getBuilderTargetPath($builder));
	}

	public function testNullablePathOverridesCanBeSet(): void
	{
		$configuration = $this->createConfiguration();
		$project = $configuration->getProjects()[0];
		$builder = $configuration->getBuilders()[0];

		$configuration->setProjectBasePath();
		$configuration->setBuilderTargetPath();
		self::assertSame('src/', $configuration->getProjectPath($project));
		self::assertSame('doc/API/', $configuration->getBuilderTargetPath($builder));

		self::assertSame($configuration, $configuration->setProjectBasePath('/tmp/project'));
		self::assertSame('/tmp/project', $configuration->getProjectPath($project));
		self::assertSame($configuration, $configuration->setBuilderTargetPath('/tmp/docs'));
		self::assertSame('/tmp/docs', $configuration->getBuilderTargetPath($builder));
	}

	public function testTraceCanBeChangedThroughVerboseConfiguration(): void
	{
		$configuration = $this->createConfiguration();

		$configuration->setTrace(true);
		self::assertTrue($configuration->getTrace());
		self::assertTrue($configuration->getVerbose('trace'));

		$configuration->setTrace(false);
		self::assertFalse($configuration->getTrace());
	}
}