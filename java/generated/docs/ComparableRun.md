

# ComparableRun


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**run** | [**Run**](Run.md) |  |  |
|**caseCount** | **Long** | The cases of the run&#39;s dataset version. |  |
|**comparable** | **Boolean** | Whether the run can be compared with the one asked about. |  |
|**reasons** | **List&lt;String&gt;** | Empty when &#x60;comparable&#x60;. Else &#x60;other_version&#x60; (another version of the dataset), &#x60;other_dataset&#x60;, &#x60;other_project&#x60; or &#x60;failed&#x60; (the run failed). Plain strings, not an enum: show one you don&#39;t know as it is. |  |



