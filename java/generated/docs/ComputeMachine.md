

# ComputeMachine


## Properties

| Name | Type | Description | Notes |
|------------ | ------------- | ------------- | -------------|
|**id** | **UUID** |  |  |
|**name** | **String** |  |  |
|**models** | [**List&lt;ComputeModel&gt;**](ComputeModel.md) |  |  |
|**createdAt** | **OffsetDateTime** |  |  |
|**periods** | [**List&lt;ComputePeriod&gt;**](ComputePeriod.md) | Its last 100 periods, newest first. |  |
|**morePeriods** | **Boolean** | It has older periods than those listed (listComputePeriods). |  |



