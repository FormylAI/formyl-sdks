

# GetComparison422Response

## anyOf schemas
* [ComparisonRefused](ComparisonRefused.md)
* [GroupRefusal](GroupRefusal.md)

## Example
```java
// Import classes:
import ai.formyl.model.GetComparison422Response;
import ai.formyl.model.ComparisonRefused;
import ai.formyl.model.GroupRefusal;

public class Example {
    public static void main(String[] args) {
        GetComparison422Response exampleGetComparison422Response = new GetComparison422Response();

        // create a new ComparisonRefused
        ComparisonRefused exampleComparisonRefused = new ComparisonRefused();
        // set GetComparison422Response to ComparisonRefused
        exampleGetComparison422Response.setActualInstance(exampleComparisonRefused);
        // to get back the ComparisonRefused set earlier
        ComparisonRefused testComparisonRefused = (ComparisonRefused) exampleGetComparison422Response.getActualInstance();

        // create a new GroupRefusal
        GroupRefusal exampleGroupRefusal = new GroupRefusal();
        // set GetComparison422Response to GroupRefusal
        exampleGetComparison422Response.setActualInstance(exampleGroupRefusal);
        // to get back the GroupRefusal set earlier
        GroupRefusal testGroupRefusal = (GroupRefusal) exampleGetComparison422Response.getActualInstance();
    }
}
```


