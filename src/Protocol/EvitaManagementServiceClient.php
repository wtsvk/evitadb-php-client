<?php
// GENERATED CODE -- DO NOT EDIT!

namespace Wtsvk\EvitaDbClient\Protocol;

/**
 * This service contains RPCs that could be called by gRPC clients on evitaDB. Main purpose of this service is to provide
 * a way to create sessions and catalogs, and to update the catalog.
 */
class EvitaManagementServiceClient extends \Grpc\BaseStub {

    /**
     * @param string $hostname hostname
     * @param array $opts channel options
     * @param \Grpc\Channel $channel (optional) re-use channel object
     */
    public function __construct($hostname, $opts, $channel = null) {
        parent::__construct($hostname, $opts, $channel);
    }

    /**
     * Procedure used to obtain server status.
     * @param \Google\Protobuf\GPBEmpty $argument input argument
     * @param array $metadata metadata
     * @param array $options call options
     * @return \Grpc\UnaryCall
     */
    public function ServerStatus(\Google\Protobuf\GPBEmpty $argument,
      $metadata = [], $options = []) {
        return $this->_simpleRequest('/io.evitadb.externalApi.grpc.generated.EvitaManagementService/ServerStatus',
        $argument,
        ['\Wtsvk\EvitaDbClient\Protocol\GrpcEvitaServerStatusResponse', 'decode'],
        $metadata, $options);
    }

    /**
     * Procedure used to obtain server configuration.
     * @param \Google\Protobuf\GPBEmpty $argument input argument
     * @param array $metadata metadata
     * @param array $options call options
     * @return \Grpc\UnaryCall
     */
    public function GetConfiguration(\Google\Protobuf\GPBEmpty $argument,
      $metadata = [], $options = []) {
        return $this->_simpleRequest('/io.evitadb.externalApi.grpc.generated.EvitaManagementService/GetConfiguration',
        $argument,
        ['\Wtsvk\EvitaDbClient\Protocol\GrpcEvitaConfigurationResponse', 'decode'],
        $metadata, $options);
    }

    /**
     * Procedure used to obtain the curated subset of the engine configuration that is safe to expose to any client.
     * Unlike GetConfiguration this procedure is available also when the engine runs in read-only mode.
     * @param \Google\Protobuf\GPBEmpty $argument input argument
     * @param array $metadata metadata
     * @param array $options call options
     * @return \Grpc\UnaryCall
     */
    public function GetEngineSettings(\Google\Protobuf\GPBEmpty $argument,
      $metadata = [], $options = []) {
        return $this->_simpleRequest('/io.evitadb.externalApi.grpc.generated.EvitaManagementService/GetEngineSettings',
        $argument,
        ['\Wtsvk\EvitaDbClient\Protocol\GrpcEvitaEngineSettingsResponse', 'decode'],
        $metadata, $options);
    }

    /**
     * Deprecated since 2026.3 - superseded by `GetAllCatalogStatisticsSnapshots`, and by
     * `GetCatalogStatisticsSnapshot` / `GetEntityCollectionStatisticsSnapshot` when a single catalog or collection is
     * wanted. This one computes every statistic of every catalog on every call and returns them in a fixed flat shape
     * whose size grows with the number of entity collections, it cannot report *why* a figure is missing (an unknown
     * value is indistinguishable from a real `-1`), and it offers no way to ask for one catalog or one collection. Its
     * semantics are frozen and will not change while it remains.
     * @param \Google\Protobuf\GPBEmpty $argument input argument
     * @param array $metadata metadata
     * @param array $options call options
     * @return \Grpc\UnaryCall
     */
    public function GetCatalogStatistics(\Google\Protobuf\GPBEmpty $argument,
      $metadata = [], $options = []) {
        return $this->_simpleRequest('/io.evitadb.externalApi.grpc.generated.EvitaManagementService/GetCatalogStatistics',
        $argument,
        ['\Wtsvk\EvitaDbClient\Protocol\GrpcEvitaCatalogStatisticsResponse', 'decode'],
        $metadata, $options);
    }

    /**
     * Procedure used to obtain a component-selected statistics snapshot of one named catalog. The client names the
     * components it needs and the server computes only those, so a polled management screen pays for what it displays.
     * @param \Wtsvk\EvitaDbClient\Protocol\GrpcCatalogStatisticsSnapshotRequest $argument input argument
     * @param array $metadata metadata
     * @param array $options call options
     * @return \Grpc\UnaryCall
     */
    public function GetCatalogStatisticsSnapshot(\Wtsvk\EvitaDbClient\Protocol\GrpcCatalogStatisticsSnapshotRequest $argument,
      $metadata = [], $options = []) {
        return $this->_simpleRequest('/io.evitadb.externalApi.grpc.generated.EvitaManagementService/GetCatalogStatisticsSnapshot',
        $argument,
        ['\Wtsvk\EvitaDbClient\Protocol\GrpcCatalogStatisticsSnapshotResponse', 'decode'],
        $metadata, $options);
    }

    /**
     * Procedure used to obtain component-selected statistics snapshots of every catalog known to the server, ordered by
     * catalog name. The component-selected replacement for the deprecated `GetCatalogStatistics`.
     * @param \Wtsvk\EvitaDbClient\Protocol\GrpcAllCatalogStatisticsSnapshotRequest $argument input argument
     * @param array $metadata metadata
     * @param array $options call options
     * @return \Grpc\UnaryCall
     */
    public function GetAllCatalogStatisticsSnapshots(\Wtsvk\EvitaDbClient\Protocol\GrpcAllCatalogStatisticsSnapshotRequest $argument,
      $metadata = [], $options = []) {
        return $this->_simpleRequest('/io.evitadb.externalApi.grpc.generated.EvitaManagementService/GetAllCatalogStatisticsSnapshots',
        $argument,
        ['\Wtsvk\EvitaDbClient\Protocol\GrpcAllCatalogStatisticsSnapshotResponse', 'decode'],
        $metadata, $options);
    }

    /**
     * Procedure used to obtain a component-selected statistics snapshot of one entity collection. This is the only way
     * to obtain per-collection numbers - the catalog-level procedures report aggregates and never break them down by
     * collection.
     * @param \Wtsvk\EvitaDbClient\Protocol\GrpcEntityCollectionStatisticsSnapshotRequest $argument input argument
     * @param array $metadata metadata
     * @param array $options call options
     * @return \Grpc\UnaryCall
     */
    public function GetEntityCollectionStatisticsSnapshot(\Wtsvk\EvitaDbClient\Protocol\GrpcEntityCollectionStatisticsSnapshotRequest $argument,
      $metadata = [], $options = []) {
        return $this->_simpleRequest('/io.evitadb.externalApi.grpc.generated.EvitaManagementService/GetEntityCollectionStatisticsSnapshot',
        $argument,
        ['\Wtsvk\EvitaDbClient\Protocol\GrpcEntityCollectionStatisticsSnapshotResponse', 'decode'],
        $metadata, $options);
    }

    /**
     * Procedure used to list the indexes of one entity collection, or the ones a catalog holds itself, a page at a
     * time. Where the index summary reported by `GetEntityCollectionStatisticsSnapshot` counts indexes by type and
     * scope, this enumerates them individually - the drill-down that follows an alarming count. Which owner is listed
     * is chosen by `GrpcIndexBrowseRequest.entityType`; both answer with the same rows.
     *
     * Never poll the collection form. Every call walks the collection's whole index map, unavoidably: there is no
     * per-type index of the indexes to consult, and building one would duplicate every key while still costing a full
     * pass to order. Filters and ordering change the constant, not the growth, and paging keeps the answer small rather
     * than the work behind it. The catalog form is bounded by the number of scopes and carries none of that cost.
     * @param \Wtsvk\EvitaDbClient\Protocol\GrpcIndexBrowseRequest $argument input argument
     * @param array $metadata metadata
     * @param array $options call options
     * @return \Grpc\UnaryCall
     */
    public function BrowseIndexes(\Wtsvk\EvitaDbClient\Protocol\GrpcIndexBrowseRequest $argument,
      $metadata = [], $options = []) {
        return $this->_simpleRequest('/io.evitadb.externalApi.grpc.generated.EvitaManagementService/BrowseIndexes',
        $argument,
        ['\Wtsvk\EvitaDbClient\Protocol\GrpcIndexBrowseResponse', 'decode'],
        $metadata, $options);
    }

    /**
     * Procedure used to describe one index in full - what it occupies on the heap, and how well it discriminates. The
     * drill-down that follows `BrowseIndexes`.
     *
     * The caller names the index, and that is what bounds the cost: the heap estimate walks the index's contents, so
     * this is affordable for one index and would not be for a collection holding hundreds of thousands. There is
     * deliberately no procedure that measures a whole collection; a client that wants a total calls this in parallel
     * and sums the results.
     * @param \Wtsvk\EvitaDbClient\Protocol\GrpcIndexDetailRequest $argument input argument
     * @param array $metadata metadata
     * @param array $options call options
     * @return \Grpc\UnaryCall
     */
    public function GetIndexDetail(\Wtsvk\EvitaDbClient\Protocol\GrpcIndexDetailRequest $argument,
      $metadata = [], $options = []) {
        return $this->_simpleRequest('/io.evitadb.externalApi.grpc.generated.EvitaManagementService/GetIndexDetail',
        $argument,
        ['\Wtsvk\EvitaDbClient\Protocol\GrpcIndexDetailResponse', 'decode'],
        $metadata, $options);
    }

    /**
     * Procedure used to report how often each schema capability of one owner was asked for by queries, against how often
     * mutations had to maintain it - the "you never filter by EAN, so why are you paying to keep its filter index up to
     * date?" reading. Which owner is reported is chosen by `GrpcSchemaCapabilityUsageRequest.entityType`.
     *
     * Where `BrowseIndexes` enumerates the physical indexes and what each of them costs, this reports the schema flags
     * those indexes exist to serve. That is the granularity an operator can act on, since dropping a flag is one schema
     * mutation that removes every index maintaining it at once - and it is why the two are separate procedures rather
     * than extra fields on a browse row. Read `GrpcSchemaCapabilityUsage` before acting on either count; in particular
     * the request count is not physical index usage.
     *
     * Unlike the collection form of `BrowseIndexes` this one is cheap and may be polled: the response is bounded by the
     * schema rather than by the data, and there is no index walk behind it.
     * @param \Wtsvk\EvitaDbClient\Protocol\GrpcSchemaCapabilityUsageRequest $argument input argument
     * @param array $metadata metadata
     * @param array $options call options
     * @return \Grpc\UnaryCall
     */
    public function ListSchemaCapabilityUsage(\Wtsvk\EvitaDbClient\Protocol\GrpcSchemaCapabilityUsageRequest $argument,
      $metadata = [], $options = []) {
        return $this->_simpleRequest('/io.evitadb.externalApi.grpc.generated.EvitaManagementService/ListSchemaCapabilityUsage',
        $argument,
        ['\Wtsvk\EvitaDbClient\Protocol\GrpcSchemaCapabilityUsageResponse', 'decode'],
        $metadata, $options);
    }

    /**
     * Procedure used to restore a catalog from a client-uploaded backup via true gRPC client
     * streaming; see `RestoreCatalogUnary` for the chunked-unary alternative.
     * @param array $metadata metadata
     * @param array $options call options
     * @return \Grpc\ClientStreamingCall
     */
    public function RestoreCatalog($metadata = [], $options = []) {
        return $this->_clientStreamRequest('/io.evitadb.externalApi.grpc.generated.EvitaManagementService/RestoreCatalog',
        ['\Wtsvk\EvitaDbClient\Protocol\GrpcRestoreCatalogResponse','decode'],
        $metadata, $options);
    }

    /**
     * Procedure used to restore a catalog from a client-uploaded backup, one chunk per call (unary
     * version for gRPC/web, where true client streaming as in `RestoreCatalog` is unavailable).
     * @param \Wtsvk\EvitaDbClient\Protocol\GrpcRestoreCatalogUnaryRequest $argument input argument
     * @param array $metadata metadata
     * @param array $options call options
     * @return \Grpc\UnaryCall
     */
    public function RestoreCatalogUnary(\Wtsvk\EvitaDbClient\Protocol\GrpcRestoreCatalogUnaryRequest $argument,
      $metadata = [], $options = []) {
        return $this->_simpleRequest('/io.evitadb.externalApi.grpc.generated.EvitaManagementService/RestoreCatalogUnary',
        $argument,
        ['\Wtsvk\EvitaDbClient\Protocol\GrpcRestoreCatalogUnaryResponse', 'decode'],
        $metadata, $options);
    }

    /**
     * Procedure used to restore a catalog from a backup file already stored on the server, without
     * re-uploading it.
     * @param \Wtsvk\EvitaDbClient\Protocol\GrpcRestoreCatalogFromServerFileRequest $argument input argument
     * @param array $metadata metadata
     * @param array $options call options
     * @return \Grpc\UnaryCall
     */
    public function RestoreCatalogFromServerFile(\Wtsvk\EvitaDbClient\Protocol\GrpcRestoreCatalogFromServerFileRequest $argument,
      $metadata = [], $options = []) {
        return $this->_simpleRequest('/io.evitadb.externalApi.grpc.generated.EvitaManagementService/RestoreCatalogFromServerFile',
        $argument,
        ['\Wtsvk\EvitaDbClient\Protocol\GrpcRestoreCatalogResponse', 'decode'],
        $metadata, $options);
    }

    /**
     * Procedure used to put a catalog back to an earlier version of itself, replacing the catalog
     * currently served under the target name. Nothing is uploaded - the server backs up the requested
     * version and restores it in one tracked operation. BEWARE: this purges the replaced catalog.
     * @param \Wtsvk\EvitaDbClient\Protocol\GrpcRestoreCatalogToVersionRequest $argument input argument
     * @param array $metadata metadata
     * @param array $options call options
     * @return \Grpc\UnaryCall
     */
    public function RestoreCatalogToVersion(\Wtsvk\EvitaDbClient\Protocol\GrpcRestoreCatalogToVersionRequest $argument,
      $metadata = [], $options = []) {
        return $this->_simpleRequest('/io.evitadb.externalApi.grpc.generated.EvitaManagementService/RestoreCatalogToVersion',
        $argument,
        ['\Wtsvk\EvitaDbClient\Protocol\GrpcRestoreCatalogToVersionResponse', 'decode'],
        $metadata, $options);
    }

    /**
     * Procedure used to get listing of task statuses.
     * @param \Wtsvk\EvitaDbClient\Protocol\GrpcTaskStatusesRequest $argument input argument
     * @param array $metadata metadata
     * @param array $options call options
     * @return \Grpc\UnaryCall
     */
    public function ListTaskStatuses(\Wtsvk\EvitaDbClient\Protocol\GrpcTaskStatusesRequest $argument,
      $metadata = [], $options = []) {
        return $this->_simpleRequest('/io.evitadb.externalApi.grpc.generated.EvitaManagementService/ListTaskStatuses',
        $argument,
        ['\Wtsvk\EvitaDbClient\Protocol\GrpcTaskStatusesResponse', 'decode'],
        $metadata, $options);
    }

    /**
     * Procedure used to get detail of particular task status.
     * @param \Wtsvk\EvitaDbClient\Protocol\GrpcTaskStatusRequest $argument input argument
     * @param array $metadata metadata
     * @param array $options call options
     * @return \Grpc\UnaryCall
     */
    public function GetTaskStatus(\Wtsvk\EvitaDbClient\Protocol\GrpcTaskStatusRequest $argument,
      $metadata = [], $options = []) {
        return $this->_simpleRequest('/io.evitadb.externalApi.grpc.generated.EvitaManagementService/GetTaskStatus',
        $argument,
        ['\Wtsvk\EvitaDbClient\Protocol\GrpcTaskStatusResponse', 'decode'],
        $metadata, $options);
    }

    /**
     * Procedure used to get multiple details of particular task statuses.
     * @param \Wtsvk\EvitaDbClient\Protocol\GrpcSpecifiedTaskStatusesRequest $argument input argument
     * @param array $metadata metadata
     * @param array $options call options
     * @return \Grpc\UnaryCall
     */
    public function GetTaskStatuses(\Wtsvk\EvitaDbClient\Protocol\GrpcSpecifiedTaskStatusesRequest $argument,
      $metadata = [], $options = []) {
        return $this->_simpleRequest('/io.evitadb.externalApi.grpc.generated.EvitaManagementService/GetTaskStatuses',
        $argument,
        ['\Wtsvk\EvitaDbClient\Protocol\GrpcSpecifiedTaskStatusesResponse', 'decode'],
        $metadata, $options);
    }

    /**
     * Procedure used to cancel queued or running task.
     * @param \Wtsvk\EvitaDbClient\Protocol\GrpcCancelTaskRequest $argument input argument
     * @param array $metadata metadata
     * @param array $options call options
     * @return \Grpc\UnaryCall
     */
    public function CancelTask(\Wtsvk\EvitaDbClient\Protocol\GrpcCancelTaskRequest $argument,
      $metadata = [], $options = []) {
        return $this->_simpleRequest('/io.evitadb.externalApi.grpc.generated.EvitaManagementService/CancelTask',
        $argument,
        ['\Wtsvk\EvitaDbClient\Protocol\GrpcCancelTaskResponse', 'decode'],
        $metadata, $options);
    }

    /**
     * Procedure used to get listing of files available for fetching.
     * @param \Wtsvk\EvitaDbClient\Protocol\GrpcFilesToFetchRequest $argument input argument
     * @param array $metadata metadata
     * @param array $options call options
     * @return \Grpc\UnaryCall
     */
    public function ListFilesToFetch(\Wtsvk\EvitaDbClient\Protocol\GrpcFilesToFetchRequest $argument,
      $metadata = [], $options = []) {
        return $this->_simpleRequest('/io.evitadb.externalApi.grpc.generated.EvitaManagementService/ListFilesToFetch',
        $argument,
        ['\Wtsvk\EvitaDbClient\Protocol\GrpcFilesToFetchResponse', 'decode'],
        $metadata, $options);
    }

    /**
     * Procedure used to get single file by its id available for fetching.
     * @param \Wtsvk\EvitaDbClient\Protocol\GrpcFileToFetchRequest $argument input argument
     * @param array $metadata metadata
     * @param array $options call options
     * @return \Grpc\UnaryCall
     */
    public function GetFileToFetch(\Wtsvk\EvitaDbClient\Protocol\GrpcFileToFetchRequest $argument,
      $metadata = [], $options = []) {
        return $this->_simpleRequest('/io.evitadb.externalApi.grpc.generated.EvitaManagementService/GetFileToFetch',
        $argument,
        ['\Wtsvk\EvitaDbClient\Protocol\GrpcFileToFetchResponse', 'decode'],
        $metadata, $options);
    }

    /**
     * Procedure used to get file contents, streamed back to the client in chunks.
     * @param \Wtsvk\EvitaDbClient\Protocol\GrpcFetchFileRequest $argument input argument
     * @param array $metadata metadata
     * @param array $options call options
     * @return \Grpc\ServerStreamingCall
     */
    public function FetchFile(\Wtsvk\EvitaDbClient\Protocol\GrpcFetchFileRequest $argument,
      $metadata = [], $options = []) {
        return $this->_serverStreamRequest('/io.evitadb.externalApi.grpc.generated.EvitaManagementService/FetchFile',
        $argument,
        ['\Wtsvk\EvitaDbClient\Protocol\GrpcFetchFileResponse', 'decode'],
        $metadata, $options);
    }

    /**
     * Procedure used to delete file contents
     * @param \Wtsvk\EvitaDbClient\Protocol\GrpcDeleteFileToFetchRequest $argument input argument
     * @param array $metadata metadata
     * @param array $options call options
     * @return \Grpc\UnaryCall
     */
    public function DeleteFile(\Wtsvk\EvitaDbClient\Protocol\GrpcDeleteFileToFetchRequest $argument,
      $metadata = [], $options = []) {
        return $this->_simpleRequest('/io.evitadb.externalApi.grpc.generated.EvitaManagementService/DeleteFile',
        $argument,
        ['\Wtsvk\EvitaDbClient\Protocol\GrpcDeleteFileToFetchResponse', 'decode'],
        $metadata, $options);
    }

    /**
     * List reserved keywords
     * @param \Google\Protobuf\GPBEmpty $argument input argument
     * @param array $metadata metadata
     * @param array $options call options
     * @return \Grpc\UnaryCall
     */
    public function ListReservedKeywords(\Google\Protobuf\GPBEmpty $argument,
      $metadata = [], $options = []) {
        return $this->_simpleRequest('/io.evitadb.externalApi.grpc.generated.EvitaManagementService/ListReservedKeywords',
        $argument,
        ['\Wtsvk\EvitaDbClient\Protocol\GrpcReservedKeywordsResponse', 'decode'],
        $metadata, $options);
    }

}
