# package:fhir.onc.bhp@0.2.0 | structuredefinition-program-info - FHIR R4

## Grant Program ID and Number Extension

| | |
| :--- | :--- |
| *Official URL:*`http://fhir.org/guides/onc/bhp/StructureDefinition/program-info` | *Version:*0.2.0 |
| *Parent:* | *Computable Name:* |

### Formal Views of Profile Content

diff
hybrid
snap

show common

* **GrantProgramIdAndNumber** ([Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)): id
  * C: 
  * : 0..1
  * [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json): [string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json)
  * **Element id**```Extension```**Short description**Grant Program ID and Number**Definition**This complex extension defines the representation of Grant Program ID as well as grant number.**Data type**[Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
**Mappings*** **rim: **n/a
* **rim: **N/A: There are no (further) constraints on this element**Element id**```Extension.id```**Short description**Unique id for inter-element referencing**Definition**Unique id for the element within a resource (for internal references). This may be any string value that does not contain spaces.**Data type**[string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json)**Mappings*** **rim: **n/a

* **GrantProgramIdAndNumber** ([Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)): extension
  * C: C
  * : 1..*
  * [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json): [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)
  * **Element id**```Extension```**Short description**Grant Program ID and Number**Definition**This complex extension defines the representation of Grant Program ID as well as grant number.**Data type**[Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
**Mappings*** **rim: **n/a
* **rim: **N/A: There are no (further) constraints on this element**Element id**```Extension.extension```**Short description**Additional content defined by implementations**Alternate names**extensions, user content**Definition**May be used to represent additional information that is not part of the basic definition of the element. To make the use of extensions safe and manageable, there is a strict set of governance applied to the definition and use of extensions. Though any implementer can define an extension, there is a set of requirements that SHALL be met as part of the definition of the extension.**Comments**There can be no stigma associated with the use of extensions by any application, project, or standard - regardless of the institution or jurisdiction that uses or defines the extensions. The use of extensions is what allows the FHIR specification to retain a core level of simplicity for everyone.**Data type**[Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)**Slicing**Unordered, Open, by url(Value)Extensions are always sliced by (at least) url**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
**Mappings*** **rim: **n/a
* **rim: **N/A

* **GrantProgramIdAndNumber** ([Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)): program-id
  * C: SC
  * : 0..1
  * [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json): [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)
  * **Element id**```Extension```**Short description**Grant Program ID and Number**Definition**This complex extension defines the representation of Grant Program ID as well as grant number.**Data type**[Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
**Mappings*** **rim: **n/a
* **rim: **N/A: **Element id**```Extension.extension:program-id```**Short description**The program id for a program that that is participating in a designated behavioral health program.**Alternate names**extensions, user content**Definition**The program id for a program that that is participating in a designated behavioral health program.**Comments**There can be no stigma associated with the use of extensions by any application, project, or standard - regardless of the institution or jurisdiction that uses or defines the extensions. The use of extensions is what allows the FHIR specification to retain a core level of simplicity for everyone.**Data type**[Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
**Mappings*** **rim: **n/a
* **rim: **N/A

* **GrantProgramIdAndNumber** ([Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)): id
  * C: 
  * : 0..1
  * [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json): [string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json)
  * **Element id**```Extension```**Short description**Grant Program ID and Number**Definition**This complex extension defines the representation of Grant Program ID as well as grant number.**Data type**[Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
**Mappings*** **rim: **n/a
* **rim: **N/A: There are no (further) constraints on this element**Element id**```Extension.extension:program-id.id```**Short description**Unique id for inter-element referencing**Definition**Unique id for the element within a resource (for internal references). This may be any string value that does not contain spaces.**Data type**[string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json)**Mappings*** **rim: **n/a

* **GrantProgramIdAndNumber** ([Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)): extension
  * C: C
  * : 0..0
  * [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json): [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)
  * **Element id**```Extension```**Short description**Grant Program ID and Number**Definition**This complex extension defines the representation of Grant Program ID as well as grant number.**Data type**[Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
**Mappings*** **rim: **n/a
* **rim: **N/A: There are no (further) constraints on this element**Element id**```Extension.extension:program-id.extension```**Short description**Additional content defined by implementations**Alternate names**extensions, user content**Definition**May be used to represent additional information that is not part of the basic definition of the element. To make the use of extensions safe and manageable, there is a strict set of governance applied to the definition and use of extensions. Though any implementer can define an extension, there is a set of requirements that SHALL be met as part of the definition of the extension.**Comments**There can be no stigma associated with the use of extensions by any application, project, or standard - regardless of the institution or jurisdiction that uses or defines the extensions. The use of extensions is what allows the FHIR specification to retain a core level of simplicity for everyone.**Data type**[Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)**Slicing**Unordered, Open, by url(Value)Extensions are always sliced by (at least) url**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
**Mappings*** **rim: **n/a
* **rim: **N/A

* **GrantProgramIdAndNumber** ([Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)): url
  * C: 
  * : 1..1
  * [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json): [uri](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-uri.json)Fixed Value
  * **Element id**```Extension```**Short description**Grant Program ID and Number**Definition**This complex extension defines the representation of Grant Program ID as well as grant number.**Data type**[Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
**Mappings*** **rim: **n/a
* **rim: **N/A: **Element id**```Extension.extension:program-id.url```**Short description**identifies the meaning of the extension**Definition**Source of the definition for the extension code - a logical name or a URL.**Comments**The definition may point directly to a computable or human-readable definition of the extensibility codes, or it may be a logical URI as declared in some other specification. The definition SHALL be a URI for the Structure Definition defining the extension.**Data type**[uri](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-uri.json)**Fixed value**```program-id```**Mappings*** **rim: **N/A

* **GrantProgramIdAndNumber** ([Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)): value[x]
  * C: 
  * : 1..1
  * [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json): 
  * **Element id**```Extension```**Short description**Grant Program ID and Number**Definition**This complex extension defines the representation of Grant Program ID as well as grant number.**Data type**[Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
**Mappings*** **rim: **n/a
* **rim: **N/A: There are no (further) constraints on this element**Element id**```Extension.extension:program-id.value[x]```**Short description**Value of extension**Definition**Value of extension - must be one of a constrained set of the data types (see [Extensibility](http://hl7.org/fhir/R4/extensibility.html) for a list).**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **rim: **N/A

* **GrantProgramIdAndNumber** ([Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)): valueString
  * C: 
  * : 
  * [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json): [string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json)
  * **Element id**```Extension```**Short description**Grant Program ID and Number**Definition**This complex extension defines the representation of Grant Program ID as well as grant number.**Data type**[Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
**Mappings*** **rim: **n/a
* **rim: **N/A: **Data type**[string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json)
* **GrantProgramIdAndNumber** ([Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)): grant-number
  * C: SC
  * : 0..1
  * [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json): [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)
  * **Element id**```Extension```**Short description**Grant Program ID and Number**Definition**This complex extension defines the representation of Grant Program ID as well as grant number.**Data type**[Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
**Mappings*** **rim: **n/a
* **rim: **N/A: **Element id**```Extension.extension:grant-number```**Short description**The grant number that the behavioral health service is operating under.**Alternate names**extensions, user content**Definition**The grant number that the behavioral health service is operating under.**Comments**There can be no stigma associated with the use of extensions by any application, project, or standard - regardless of the institution or jurisdiction that uses or defines the extensions. The use of extensions is what allows the FHIR specification to retain a core level of simplicity for everyone.**Data type**[Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
**Mappings*** **rim: **n/a
* **rim: **N/A

* **GrantProgramIdAndNumber** ([Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)): id
  * C: 
  * : 0..1
  * [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json): [string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json)
  * **Element id**```Extension```**Short description**Grant Program ID and Number**Definition**This complex extension defines the representation of Grant Program ID as well as grant number.**Data type**[Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
**Mappings*** **rim: **n/a
* **rim: **N/A: There are no (further) constraints on this element**Element id**```Extension.extension:grant-number.id```**Short description**Unique id for inter-element referencing**Definition**Unique id for the element within a resource (for internal references). This may be any string value that does not contain spaces.**Data type**[string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json)**Mappings*** **rim: **n/a

* **GrantProgramIdAndNumber** ([Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)): extension
  * C: C
  * : 0..0
  * [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json): [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)
  * **Element id**```Extension```**Short description**Grant Program ID and Number**Definition**This complex extension defines the representation of Grant Program ID as well as grant number.**Data type**[Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
**Mappings*** **rim: **n/a
* **rim: **N/A: There are no (further) constraints on this element**Element id**```Extension.extension:grant-number.extension```**Short description**Additional content defined by implementations**Alternate names**extensions, user content**Definition**May be used to represent additional information that is not part of the basic definition of the element. To make the use of extensions safe and manageable, there is a strict set of governance applied to the definition and use of extensions. Though any implementer can define an extension, there is a set of requirements that SHALL be met as part of the definition of the extension.**Comments**There can be no stigma associated with the use of extensions by any application, project, or standard - regardless of the institution or jurisdiction that uses or defines the extensions. The use of extensions is what allows the FHIR specification to retain a core level of simplicity for everyone.**Data type**[Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)**Slicing**Unordered, Open, by url(Value)Extensions are always sliced by (at least) url**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
**Mappings*** **rim: **n/a
* **rim: **N/A

* **GrantProgramIdAndNumber** ([Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)): url
  * C: 
  * : 1..1
  * [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json): [uri](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-uri.json)Fixed Value
  * **Element id**```Extension```**Short description**Grant Program ID and Number**Definition**This complex extension defines the representation of Grant Program ID as well as grant number.**Data type**[Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
**Mappings*** **rim: **n/a
* **rim: **N/A: **Element id**```Extension.extension:grant-number.url```**Short description**identifies the meaning of the extension**Definition**Source of the definition for the extension code - a logical name or a URL.**Comments**The definition may point directly to a computable or human-readable definition of the extensibility codes, or it may be a logical URI as declared in some other specification. The definition SHALL be a URI for the Structure Definition defining the extension.**Data type**[uri](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-uri.json)**Fixed value**```grant-number```**Mappings*** **rim: **N/A

* **GrantProgramIdAndNumber** ([Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)): value[x]
  * C: 
  * : 0..1
  * [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json): 
  * **Element id**```Extension```**Short description**Grant Program ID and Number**Definition**This complex extension defines the representation of Grant Program ID as well as grant number.**Data type**[Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
**Mappings*** **rim: **n/a
* **rim: **N/A: There are no (further) constraints on this element**Element id**```Extension.extension:grant-number.value[x]```**Short description**Value of extension**Definition**Value of extension - must be one of a constrained set of the data types (see [Extensibility](http://hl7.org/fhir/R4/extensibility.html) for a list).**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **rim: **N/A

* **GrantProgramIdAndNumber** ([Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)): valueString
  * C: 
  * : 
  * [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json): [string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json)
  * **Element id**```Extension```**Short description**Grant Program ID and Number**Definition**This complex extension defines the representation of Grant Program ID as well as grant number.**Data type**[Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
**Mappings*** **rim: **n/a
* **rim: **N/A: **Data type**[string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json)
* **GrantProgramIdAndNumber** ([Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)): url
  * C: 
  * : 1..1
  * [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json): [uri](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-uri.json)Fixed Value
  * **Element id**```Extension```**Short description**Grant Program ID and Number**Definition**This complex extension defines the representation of Grant Program ID as well as grant number.**Data type**[Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
**Mappings*** **rim: **n/a
* **rim: **N/A: **Element id**```Extension.url```**Short description**identifies the meaning of the extension**Definition**Source of the definition for the extension code - a logical name or a URL.**Comments**The definition may point directly to a computable or human-readable definition of the extensibility codes, or it may be a logical URI as declared in some other specification. The definition SHALL be a URI for the Structure Definition defining the extension.**Data type**[uri](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-uri.json)**Fixed value**```http://fhir.org/guides/onc/bhp/StructureDefinition/program-info```**Mappings*** **rim: **N/A

* **GrantProgramIdAndNumber** ([Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)): value[x]
  * C: 
  * : 0..0
  * [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json): 
  * **Element id**```Extension```**Short description**Grant Program ID and Number**Definition**This complex extension defines the representation of Grant Program ID as well as grant number.**Data type**[Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
**Mappings*** **rim: **n/a
* **rim: **N/A: There are no (further) constraints on this element**Element id**```Extension.value[x]```**Short description**Value of extension**Definition**Value of extension - must be one of a constrained set of the data types (see [Extensibility](http://hl7.org/fhir/R4/extensibility.html) for a list).**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **rim: **N/A


| | |
| :--- | :--- |
| Extension | C |
| Short | Grant Program ID and Number |
| Definition | This complex extension defines the representation of Grant Program ID as well as grant number. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
 |
| Mappings | * **rim: **n/a
* **rim: **N/A
 |
| Extension.id |  |
| Short | Unique id for inter-element referencing |
| Definition | Unique id for the element within a resource (for internal references). This may be any string value that does not contain spaces. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json) |
| Mappings | * **rim: **n/a
 |
| Extension.extension | C |
| Short | Additional content defined by implementations |
| Definition | May be used to represent additional information that is not part of the basic definition of the element. To make the use of extensions safe and manageable, there is a strict set of governance applied to the definition and use of extensions. Though any implementer can define an extension, there is a set of requirements that SHALL be met as part of the definition of the extension. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 1..* |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json) |
| Alias | extensions, user content |
| Comments | There can be no stigma associated with the use of extensions by any application, project, or standard - regardless of the institution or jurisdiction that uses or defines the extensions. The use of extensions is what allows the FHIR specification to retain a core level of simplicity for everyone. |
| [Slicing](http://hl7.org/fhir/r4/profiling.html#slicing) | Unordered, Open, by url(Value)Extensions are always sliced by (at least) url |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
 |
| Mappings | * **rim: **n/a
* **rim: **N/A
 |
| Extension.extension:program-id | SC |
| Short | The program id for a program that that is participating in a designated behavioral health program. |
| Definition | The program id for a program that that is participating in a designated behavioral health program. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json) |
| [Must Support](http://hl7.org/fhir/r4/conformance-rules.html#mustSupport) | True |
| Alias | extensions, user content |
| Comments | There can be no stigma associated with the use of extensions by any application, project, or standard - regardless of the institution or jurisdiction that uses or defines the extensions. The use of extensions is what allows the FHIR specification to retain a core level of simplicity for everyone. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
 |
| Mappings | * **rim: **n/a
* **rim: **N/A
 |
| Extension.extension:program-id.id |  |
| Short | Unique id for inter-element referencing |
| Definition | Unique id for the element within a resource (for internal references). This may be any string value that does not contain spaces. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json) |
| Mappings | * **rim: **n/a
 |
| Extension.extension:program-id.extension | C |
| Short | Additional content defined by implementations |
| Definition | May be used to represent additional information that is not part of the basic definition of the element. To make the use of extensions safe and manageable, there is a strict set of governance applied to the definition and use of extensions. Though any implementer can define an extension, there is a set of requirements that SHALL be met as part of the definition of the extension. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..0 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json) |
| Alias | extensions, user content |
| Comments | There can be no stigma associated with the use of extensions by any application, project, or standard - regardless of the institution or jurisdiction that uses or defines the extensions. The use of extensions is what allows the FHIR specification to retain a core level of simplicity for everyone. |
| [Slicing](http://hl7.org/fhir/r4/profiling.html#slicing) | Unordered, Open, by url(Value)Extensions are always sliced by (at least) url |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
 |
| Mappings | * **rim: **n/a
* **rim: **N/A
 |
| Extension.extension:program-id.url |  |
| Short | identifies the meaning of the extension |
| Definition | Source of the definition for the extension code - a logical name or a URL. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 1..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [uri](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-uri.json) |
| Comments | The definition may point directly to a computable or human-readable definition of the extensibility codes, or it may be a logical URI as declared in some other specification. The definition SHALL be a URI for the Structure Definition defining the extension. |
| Fixed Value | ```program-id``` |
| Mappings | * **rim: **N/A
 |
| Extension.extension:program-id.value[x] |  |
| Short | Value of extension |
| Definition | Value of extension - must be one of a constrained set of the data types (see [Extensibility](http://hl7.org/fhir/R4/extensibility.html) for a list). |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 1..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json) |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **rim: **N/A
 |
| Extension.extension:grant-number | SC |
| Short | The grant number that the behavioral health service is operating under. |
| Definition | The grant number that the behavioral health service is operating under. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json) |
| [Must Support](http://hl7.org/fhir/r4/conformance-rules.html#mustSupport) | True |
| Alias | extensions, user content |
| Comments | There can be no stigma associated with the use of extensions by any application, project, or standard - regardless of the institution or jurisdiction that uses or defines the extensions. The use of extensions is what allows the FHIR specification to retain a core level of simplicity for everyone. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
 |
| Mappings | * **rim: **n/a
* **rim: **N/A
 |
| Extension.extension:grant-number.id |  |
| Short | Unique id for inter-element referencing |
| Definition | Unique id for the element within a resource (for internal references). This may be any string value that does not contain spaces. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json) |
| Mappings | * **rim: **n/a
 |
| Extension.extension:grant-number.extension | C |
| Short | Additional content defined by implementations |
| Definition | May be used to represent additional information that is not part of the basic definition of the element. To make the use of extensions safe and manageable, there is a strict set of governance applied to the definition and use of extensions. Though any implementer can define an extension, there is a set of requirements that SHALL be met as part of the definition of the extension. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..0 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json) |
| Alias | extensions, user content |
| Comments | There can be no stigma associated with the use of extensions by any application, project, or standard - regardless of the institution or jurisdiction that uses or defines the extensions. The use of extensions is what allows the FHIR specification to retain a core level of simplicity for everyone. |
| [Slicing](http://hl7.org/fhir/r4/profiling.html#slicing) | Unordered, Open, by url(Value)Extensions are always sliced by (at least) url |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
 |
| Mappings | * **rim: **n/a
* **rim: **N/A
 |
| Extension.extension:grant-number.url |  |
| Short | identifies the meaning of the extension |
| Definition | Source of the definition for the extension code - a logical name or a URL. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 1..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [uri](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-uri.json) |
| Comments | The definition may point directly to a computable or human-readable definition of the extensibility codes, or it may be a logical URI as declared in some other specification. The definition SHALL be a URI for the Structure Definition defining the extension. |
| Fixed Value | ```grant-number``` |
| Mappings | * **rim: **N/A
 |
| Extension.extension:grant-number.value[x] |  |
| Short | Value of extension |
| Definition | Value of extension - must be one of a constrained set of the data types (see [Extensibility](http://hl7.org/fhir/R4/extensibility.html) for a list). |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json) |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **rim: **N/A
 |
| Extension.url |  |
| Short | identifies the meaning of the extension |
| Definition | Source of the definition for the extension code - a logical name or a URL. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 1..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [uri](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-uri.json) |
| Comments | The definition may point directly to a computable or human-readable definition of the extensibility codes, or it may be a logical URI as declared in some other specification. The definition SHALL be a URI for the Structure Definition defining the extension. |
| Fixed Value | ```http://fhir.org/guides/onc/bhp/StructureDefinition/program-info``` |
| Mappings | * **rim: **N/A
 |
| Extension.value[x] |  |
| Short | Value of extension |
| Definition | Value of extension - must be one of a constrained set of the data types (see [Extensibility](http://hl7.org/fhir/R4/extensibility.html) for a list). |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..0 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Address](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Address.json) | [Age](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Age.json) | [Annotation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Annotation.json) | [Attachment](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Attachment.json) | [base64Binary](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-base64Binary.json) | [boolean](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-boolean.json) | [canonical](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-canonical.json) | [code](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-code.json) | [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json) | [Coding](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Coding.json) | [ContactDetail](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-ContactDetail.json) | [ContactPoint](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-ContactPoint.json) | [Contributor](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Contributor.json) | [Count](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Count.json) | [DataRequirement](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DataRequirement.json) | [date](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-date.json) | [dateTime](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-dateTime.json) | [decimal](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-decimal.json) | [Distance](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Distance.json) | [Dosage](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Dosage.json) | [Duration](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Duration.json) | [Expression](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Expression.json) | [HumanName](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-HumanName.json) | [id](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-id.json) | [Identifier](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Identifier.json) | [instant](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-instant.json) | [integer](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-integer.json) | [markdown](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-markdown.json) | [Meta](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Meta.json) | [Money](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Money.json) | [oid](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-oid.json) | [ParameterDefinition](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-ParameterDefinition.json) | [Period](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Period.json) | [positiveInt](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-positiveInt.json) | [Quantity](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Quantity.json) | [Range](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Range.json) | [Ratio](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Ratio.json) | [Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json) | [RelatedArtifact](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-RelatedArtifact.json) | [SampledData](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-SampledData.json) | [Signature](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Signature.json) | [string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json) | [time](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-time.json) | [Timing](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Timing.json) | [TriggerDefinition](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-TriggerDefinition.json) | [unsignedInt](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-unsignedInt.json) | [uri](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-uri.json) | [url](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-url.json) | [UsageContext](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-UsageContext.json) | [uuid](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-uuid.json) |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **rim: **N/A
 |

<
[StructureDefinition](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition)
xmlns
=
"
http://hl7.org/fhir
"
>

<
[id](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.id)
value
=
"
program-info
"
 />

<
[url](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.url)
value
=
"
http://fhir.org/guides/onc/bhp/StructureDefinition/program-info
"
 />

<
[version](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.version)
value
=
"
1.0.0
"
 />

<
[name](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.name)
value
=
"
GrantProgramIdAndNumber
"
 />

<
[title](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.title)
value
=
"
Grant Program ID and Number
"
 />

<
[status](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.status)
value
=
"
active
"
 />

<
[description](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.description)
value
=
"
This complex extension defines the representation of Grant Program ID as well as grant number.
"
 />

<
[fhirVersion](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.fhirVersion)
value
=
"
4.0.1
"
 />

<
[kind](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.kind)
value
=
"
complex-type
"
 />

<
[abstract](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.abstract)
value
=
"
false
"
 />

<
[context](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.context)
>

<
[type](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.context.type)
value
=
"
element
"
 />

<
[expression](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.context.expression)
value
=
"
Observation
"
 />

</
context
>

<
[type](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.type)
value
=
"
Extension
"
 />

<
[baseDefinition](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.baseDefinition)
value
=
"
http://hl7.org/fhir/StructureDefinition/Extension
"
 />

<
[derivation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.derivation)
value
=
"
constraint
"
 />

<
[differential](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential)
>

<
[element](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element)
id
=
"
Extension
"
>

<
[path](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.path)
value
=
"
Extension
"
 />

<
[short](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.short)
value
=
"
Grant Program ID and Number
"
 />

<
[definition](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.definition)
value
=
"
This complex extension defines the representation of Grant Program ID as well as grant number.
"
 />

</
element
>

<
[element](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element)
id
=
"
Extension.extension
"
>

<
[path](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.path)
value
=
"
Extension.extension
"
 />

<
[min](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.min)
value
=
"
1
"
 />

</
element
>

<
[element](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element)
id
=
"
Extension.extension:program-id
"
>

<
[path](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.path)
value
=
"
Extension.extension
"
 />

<
[sliceName](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.sliceName)
value
=
"
program-id
"
 />

<
[short](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.short)
value
=
"
The program id for a program that that is participating in a designated behavioral health program.
"
 />

<
[definition](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.definition)
value
=
"
The program id for a program that that is participating in a designated behavioral health program.
"
 />

<
[min](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.min)
value
=
"
0
"
 />

<
[max](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.max)
value
=
"
1
"
 />

<
[mustSupport](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.mustSupport)
value
=
"
true
"
 />

</
element
>

<
[element](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element)
id
=
"
Extension.extension:program-id.extension
"
>

<
[path](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.path)
value
=
"
Extension.extension.extension
"
 />

<
[max](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.max)
value
=
"
0
"
 />

</
element
>

<
[element](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element)
id
=
"
Extension.extension:program-id.url
"
>

<
[path](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.path)
value
=
"
Extension.extension.url
"
 />

<
[fixedUri](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.fixed)
value
=
"
program-id
"
 />

</
element
>

<
[element](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element)
id
=
"
Extension.extension:program-id.value[x]
"
>

<
[path](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.path)
value
=
"
Extension.extension.value[x]
"
 />

<
[min](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.min)
value
=
"
1
"
 />

<
[type](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.type)
>

<
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.type.code)
value
=
"
string
"
 />

</
type
>

</
element
>

<
[element](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element)
id
=
"
Extension.extension:grant-number
"
>

<
[path](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.path)
value
=
"
Extension.extension
"
 />

<
[sliceName](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.sliceName)
value
=
"
grant-number
"
 />

<
[short](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.short)
value
=
"
The grant number that the behavioral health service is operating under.
"
 />

<
[definition](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.definition)
value
=
"
The grant number that the behavioral health service is operating under.
"
 />

<
[min](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.min)
value
=
"
0
"
 />

<
[max](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.max)
value
=
"
1
"
 />

<
[mustSupport](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.mustSupport)
value
=
"
true
"
 />

</
element
>

<
[element](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element)
id
=
"
Extension.extension:grant-number.extension
"
>

<
[path](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.path)
value
=
"
Extension.extension.extension
"
 />

<
[max](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.max)
value
=
"
0
"
 />

</
element
>

<
[element](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element)
id
=
"
Extension.extension:grant-number.url
"
>

<
[path](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.path)
value
=
"
Extension.extension.url
"
 />

<
[fixedUri](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.fixed)
value
=
"
grant-number
"
 />

</
element
>

<
[element](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element)
id
=
"
Extension.extension:grant-number.value[x]
"
>

<
[path](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.path)
value
=
"
Extension.extension.value[x]
"
 />

<
[type](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.type)
>

<
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.type.code)
value
=
"
string
"
 />

</
type
>

</
element
>

<
[element](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element)
id
=
"
Extension.url
"
>

<
[path](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.path)
value
=
"
Extension.url
"
 />

<
[fixedUri](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.fixed)
value
=
"
http://fhir.org/guides/onc/bhp/StructureDefinition/program-info
"
 />

</
element
>

<
[element](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element)
id
=
"
Extension.value[x]
"
>

<
[path](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.path)
value
=
"
Extension.value[x]
"
 />

<
[max](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.max)
value
=
"
0
"
 />

</
element
>

</
differential
>

</
StructureDefinition
>

{

"
[resourceType](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.resourceType)
"
: 
"
StructureDefinition
"
,

"
[id](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.id)
"
: 
"
program-info
"
,

"
[url](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.url)
"
: 
"
http://fhir.org/guides/onc/bhp/StructureDefinition/program-info
"
,

"
[version](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.version)
"
: 
"
1.0.0
"
,

"
[name](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.name)
"
: 
"
GrantProgramIdAndNumber
"
,

"
[title](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.title)
"
: 
"
Grant Program ID and Number
"
,

"
[status](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.status)
"
: 
"
active
"
,

"
[description](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.description)
"
: 
"
This complex extension defines the representation of Grant Program ID as well as grant number.
"
,

"
[fhirVersion](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.fhirVersion)
"
: 
"
4.0.1
"
,

"
[kind](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.kind)
"
: 
"
complex-type
"
,

"
[abstract](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.abstract)
"
: 
false
,

"
[context](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.context)
"
: 
[

{

"
[type](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.context.type)
"
: 
"
element
"
,

"
[expression](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.context.expression)
"
: 
"
Observation
"

}

]
,

"
[type](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.type)
"
: 
"
Extension
"
,

"
[baseDefinition](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.baseDefinition)
"
: 
"
http://hl7.org/fhir/StructureDefinition/Extension
"
,

"
[derivation](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.derivation)
"
: 
"
constraint
"
,

"
[differential](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential)
"
: 
{

"
[element](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element)
"
: 
[

{

"
[id](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.id)
"
: 
"
Extension
"
,

"
[path](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.path)
"
: 
"
Extension
"
,

"
[short](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.short)
"
: 
"
Grant Program ID and Number
"
,

"
[definition](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.definition)
"
: 
"
This complex extension defines the representation of Grant Program ID as well as grant number.
"

}
,

{

"
[id](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.id)
"
: 
"
Extension.extension
"
,

"
[path](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.path)
"
: 
"
Extension.extension
"
,

"
[min](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.min)
"
: 
1

}
,

{

"
[id](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.id)
"
: 
"
Extension.extension:program-id
"
,

"
[path](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.path)
"
: 
"
Extension.extension
"
,

"
[sliceName](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.sliceName)
"
: 
"
program-id
"
,

"
[short](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.short)
"
: 
"
The program id for a program that that is participating in a designated behavioral health program.
"
,

"
[definition](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.definition)
"
: 
"
The program id for a program that that is participating in a designated behavioral health program.
"
,

"
[min](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.min)
"
: 
0
,

"
[max](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.max)
"
: 
"
1
"
,

"
[mustSupport](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.mustSupport)
"
: 
true

}
,

{

"
[id](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.id)
"
: 
"
Extension.extension:program-id.extension
"
,

"
[path](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.path)
"
: 
"
Extension.extension.extension
"
,

"
[max](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.max)
"
: 
"
0
"

}
,

{

"
[id](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.id)
"
: 
"
Extension.extension:program-id.url
"
,

"
[path](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.path)
"
: 
"
Extension.extension.url
"
,

"
[fixedUri](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.fixedUri)
"
: 
"
program-id
"

}
,

{

"
[id](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.id)
"
: 
"
Extension.extension:program-id.value[x]
"
,

"
[path](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.path)
"
: 
"
Extension.extension.value[x]
"
,

"
[min](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.min)
"
: 
1
,

"
[type](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.type)
"
: 
[

{

"
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.type.code)
"
: 
"
string
"

}

]

}
,

{

"
[id](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.id)
"
: 
"
Extension.extension:grant-number
"
,

"
[path](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.path)
"
: 
"
Extension.extension
"
,

"
[sliceName](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.sliceName)
"
: 
"
grant-number
"
,

"
[short](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.short)
"
: 
"
The grant number that the behavioral health service is operating under.
"
,

"
[definition](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.definition)
"
: 
"
The grant number that the behavioral health service is operating under.
"
,

"
[min](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.min)
"
: 
0
,

"
[max](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.max)
"
: 
"
1
"
,

"
[mustSupport](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.mustSupport)
"
: 
true

}
,

{

"
[id](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.id)
"
: 
"
Extension.extension:grant-number.extension
"
,

"
[path](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.path)
"
: 
"
Extension.extension.extension
"
,

"
[max](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.max)
"
: 
"
0
"

}
,

{

"
[id](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.id)
"
: 
"
Extension.extension:grant-number.url
"
,

"
[path](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.path)
"
: 
"
Extension.extension.url
"
,

"
[fixedUri](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.fixedUri)
"
: 
"
grant-number
"

}
,

{

"
[id](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.id)
"
: 
"
Extension.extension:grant-number.value[x]
"
,

"
[path](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.path)
"
: 
"
Extension.extension.value[x]
"
,

"
[type](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.type)
"
: 
[

{

"
[code](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.type.code)
"
: 
"
string
"

}

]

}
,

{

"
[id](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.id)
"
: 
"
Extension.url
"
,

"
[path](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.path)
"
: 
"
Extension.url
"
,

"
[fixedUri](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.fixedUri)
"
: 
"
http://fhir.org/guides/onc/bhp/StructureDefinition/program-info
"

}
,

{

"
[id](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.id)
"
: 
"
Extension.value[x]
"
,

"
[path](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.path)
"
: 
"
Extension.value[x]
"
,

"
[max](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.max)
"
: 
"
0
"

}

]

}

}

### Terminology Bindings

### Constraints

