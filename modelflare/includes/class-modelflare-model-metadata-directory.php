<?php
/**
 * Lists the text models the configured key can call.
 *
 * @package Modelflare
 */

namespace Modelflare;

use WordPress\AiClient\Providers\Http\DTO\Request;
use WordPress\AiClient\Providers\Http\DTO\Response;
use WordPress\AiClient\Providers\Http\Enums\HttpMethodEnum;
use WordPress\AiClient\Providers\Models\DTO\ModelMetadata;
use WordPress\AiClient\Providers\Models\DTO\SupportedOption;
use WordPress\AiClient\Providers\Models\Enums\CapabilityEnum;
use WordPress\AiClient\Providers\Models\Enums\OptionEnum;
use WordPress\AiClient\Providers\OpenAiCompatibleImplementation\AbstractOpenAiCompatibleModelMetadataDirectory;

defined( 'ABSPATH' ) || exit;

class ModelflareModelMetadataDirectory extends AbstractOpenAiCompatibleModelMetadataDirectory {

	/**
	 * Endpoint types that make a model a chat model. Same rule as the shared
	 * classification in subPackages/core-ts: media, embedding and rerank
	 * endpoints exclude a model, and a model with only "gemini" (Gemini image
	 * models) is never offered as chat.
	 */
	private const TEXT_ENDPOINTS     = array( 'openai', 'openai-response', 'anthropic' );
	private const EXCLUDED_ENDPOINTS = array( 'image-generation', 'openai-video', 'embeddings', 'jina-rerank' );

	protected function createRequest( HttpMethodEnum $method, string $path, array $headers = array(), $data = null ): Request {
		return new Request( $method, ModelflareProvider::url( $path ), array_merge( $headers, modelflare_attribution_headers() ), $data );
	}

	protected function parseResponseToModelMetadataList( Response $response ): array {
		$body    = $response->getData();
		$entries = is_array( $body ) && isset( $body['data'] ) && is_array( $body['data'] ) ? $body['data'] : array();

		$capabilities = array( CapabilityEnum::textGeneration(), CapabilityEnum::chatHistory() );
		$options      = array(
			new SupportedOption( OptionEnum::maxTokens() ),
			new SupportedOption( OptionEnum::temperature() ),
			new SupportedOption( OptionEnum::topP() ),
			new SupportedOption( OptionEnum::stopSequences() ),
			new SupportedOption( OptionEnum::presencePenalty() ),
			new SupportedOption( OptionEnum::frequencyPenalty() ),
			new SupportedOption( OptionEnum::outputMimeType(), array( 'text/plain', 'application/json' ) ),
			new SupportedOption( OptionEnum::outputSchema() ),
			new SupportedOption( OptionEnum::functionDeclarations() ),
			new SupportedOption( OptionEnum::customOptions() ),
		);

		$models = array();
		foreach ( $entries as $entry ) {
			if ( ! is_array( $entry ) || ! isset( $entry['id'] ) || ! is_string( $entry['id'] ) ) {
				continue;
			}
			$endpoints = isset( $entry['supported_endpoint_types'] ) && is_array( $entry['supported_endpoint_types'] ) ? $entry['supported_endpoint_types'] : array();
			if ( array_intersect( $endpoints, self::EXCLUDED_ENDPOINTS ) || ! array_intersect( $endpoints, self::TEXT_ENDPOINTS ) ) {
				continue;
			}
			$models[] = new ModelMetadata( $entry['id'], $entry['id'], $capabilities, $options );
		}
		return $models;
	}
}
