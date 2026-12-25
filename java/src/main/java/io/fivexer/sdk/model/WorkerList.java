package io.fivexer.sdk.model;

import java.util.List;
import java.util.Map;

/** Result of {@code GET /v1/workers} — the worker ids, the count and the names given to them. */
public class WorkerList {
    private List<String> workers;
    private int count;
    private Map<String, String> names;  // worker id to name; only the workers somebody named

    public List<String> getWorkers() { return workers; }
    public int getCount() { return count; }

    /** Worker id to name, holding only the workers somebody named. */
    public Map<String, String> getNames() { return names == null ? Map.of() : names; }
}
