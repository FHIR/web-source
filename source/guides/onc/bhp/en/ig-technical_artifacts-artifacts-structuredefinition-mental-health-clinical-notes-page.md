# package:fhir.onc.bhp@0.2.0 | structuredefinition-mental-health-clinical-notes - FHIR R4

## Mental Health Clinical Notes Profile

| | |
| :--- | :--- |
| *Official URL:*`http://fhir.org/guides/onc/bhp/StructureDefinition/mental-health-clinical-notes` | *Version:*0.2.0 |
| *Parent:* | *Computable Name:* |

### Formal Views of Profile Content

diff
hybrid
snap

show common

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): id
  * C: Σ
  * : 0..1
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [id](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-id.json)
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.id```**Short description**Logical id of this artifact**Definition**The logical id of the resource, as used in the URL for the resource. Once assigned, this value never changes.**Comments**The only time that a resource does not have an id is when it is being submitted to the server using a create operation.**Data type**[id](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-id.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): meta
  * C: Σ
  * : 0..1
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [Meta](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Meta.json)
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.meta```**Short description**Metadata about the resource**Definition**The metadata about the resource. This is content that is maintained by the infrastructure. Changes to the content might not always be associated with version changes to the resource.**Data type**[Meta](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Meta.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **rim: **N/A

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): implicitRules
  * C: Σ?!
  * : 0..1
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [uri](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-uri.json)
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.implicitRules```**Short description**A set of rules under which this content was created**Definition**A reference to a set of rules that were followed when the resource was constructed, and which must be understood when processing the content. Often, this is a reference to an implementation guide that defines the special rules along with other profiles etc.**Comments**Asserting this rule set restricts the content to be only understood by a limited set of trading partners. This inherently limits the usefulness of the data in the long term. However, the existing health eco-system is highly fractured, and not yet ready to define, collect, and exchange data in a generally computable sense. Wherever possible, implementers and/or specification writers should avoid using this element. Often, when used, the URL is a reference to an implementation guide that defines these special rules as part of it's narrative along with other profiles, value sets, etc.**Data type**[uri](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-uri.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): language
  * C: 
  * : 0..1
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [code](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-code.json)Binding
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.language```**Short description**Language of the resource content**Definition**The base language in which the resource is written.**Comments**Language is provided to support indexing and accessibility (typically, services such as text to speech use the language tag). The html language tag in the narrative applies to the narrative. The language tag on the resource may be used to specify the language of other presentations generated from the data in the resource. Not all the content has to be in the base language. The Resource.language should not be assumed to apply to the narrative automatically. If a language is specified, it should it also be specified on the div element in the html (see rules in HTML5 for information about the relationship between xml:lang and the html lang attribute).**Data type**[code](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-code.json)**Binding**A human language.[CommonLanguages](https://simplifier.net/resolve?scope=package:hl7.fhir.r5.core@5.0.0&filepath=package/ValueSet-languages.json) ([preferred](http://hl7.org/fhir/r4/terminologies.html#preferred))**Binding extensions**

**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): text
  * C: 
  * : 0..1
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [Narrative](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Narrative.json)
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.text```**Short description**Text summary of the resource, for human interpretation**Alternate names**narrative, html, xhtml, display**Definition**A human-readable narrative that contains a summary of the resource and can be used to represent the content of the resource to a human. The narrative need not encode all the structured data, but is required to contain sufficient detail to make it "clinically safe" for a human to just read the narrative. Resource definitions may define what content should be represented in the narrative to ensure clinical safety.**Comments**Contained resources do not have narrative. Resources that are not contained SHOULD have a narrative. In some cases, a resource may only have text with little or no additional discrete data (as long as all minOccurs=1 elements are satisfied). This may be necessary for data from legacy systems where information is captured as a "text blob" or where text is additionally entered raw or narrated and encoded information is added later.**Data type**[Narrative](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Narrative.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **rim: **N/A
* **rim: **Act.text?

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): contained
  * C: 
  * : 0..*
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [Resource](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Resource.json)
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.contained```**Short description**Contained, inline Resources**Alternate names**inline resources, anonymous resources, contained resources**Definition**These resources do not have an independent existence apart from the resource that contains them - they cannot be identified independently, and nor can they have their own independent transaction scope.**Comments**This should never be done when the content can be identified properly, as once identification is lost, it is extremely difficult (and context dependent) to restore it again. Contained resources may have profiles and tags In their meta elements, but SHALL NOT have security labels.**Data type**[Resource](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Resource.json)**Mappings*** **rim: **Entity. Role, or Act
* **rim: **N/A

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): extension
  * C: C
  * : 0..*
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.extension```**Short description**Additional content defined by implementations**Alternate names**extensions, user content**Definition**May be used to represent additional information that is not part of the basic definition of the resource. To make the use of extensions safe and manageable, there is a strict set of governance applied to the definition and use of extensions. Though any implementer can define an extension, there is a set of requirements that SHALL be met as part of the definition of the extension.**Comments**There can be no stigma associated with the use of extensions by any application, project, or standard - regardless of the institution or jurisdiction that uses or defines the extensions. The use of extensions is what allows the FHIR specification to retain a core level of simplicity for everyone.**Data type**[Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)**Slicing**Unordered, Open, by url(Value)Extensions are always sliced by (at least) url**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
**Mappings*** **rim: **n/a
* **rim: **N/A

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): modifierExtension
  * C: ?!C
  * : 0..*
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.modifierExtension```**Short description**Extensions that cannot be ignored**Alternate names**extensions, user content**Definition**May be used to represent additional information that is not part of the basic definition of the resource and that modifies the understanding of the element that contains it and/or the understanding of the containing element's descendants. Usually modifier elements provide negation or qualification. To make the use of extensions safe and manageable, there is a strict set of governance applied to the definition and use of extensions. Though any implementer is allowed to define an extension, there is a set of requirements that SHALL be met as part of the definition of the extension. Applications processing a resource are required to check for modifier extensions.Modifier extensions SHALL NOT change the meaning of any elements on Resource or DomainResource (including cannot change the meaning of modifierExtension itself).**Requirements**Modifier extensions allow for extensions that **cannot** be safely ignored to be clearly distinguished from the vast majority of extensions which can be safely ignored. This promotes interoperability by eliminating the need for implementers to prohibit the presence of extensions. For further information, see the [definition of modifier extensions](http://hl7.org/fhir/R4/extensibility.html#modifierExtension).**Comments**There can be no stigma associated with the use of extensions by any application, project, or standard - regardless of the institution or jurisdiction that uses or defines the extensions. The use of extensions is what allows the FHIR specification to retain a core level of simplicity for everyone.**Data type**[Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)**Slicing**Unordered, Open, by url(Value)Extensions are always sliced by (at least) url**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
**Mappings*** **rim: **n/a
* **rim: **N/A

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): masterIdentifier
  * C: Σ
  * : 0..1
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [Identifier](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Identifier.json)
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.masterIdentifier```**Short description**Master Version Specific Identifier**Definition**Document identifier as assigned by the source of the document. This identifier is specific to this version of the document. This unique identifier may be used elsewhere to identify this version of the document.**Requirements**The structure and format of this Id shall be consistent with the specification corresponding to the formatCode attribute. (e.g. for a DICOM standard document a 64-character numeric UID, for an HL7 CDA format a serialization of the CDA Document Id extension and root in the form "oid^extension", where OID is a 64 digits max, and the Id is a 16 UTF-8 char max. If the OID is coded without the extension then the '^' character shall not be included.).**Comments**CDA Document Id extension and root.**Data type**[Identifier](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Identifier.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **v2: **CX / EI (occasionally, more often EI maps to a resource id or a URL)
* **rim: **II - The Identifier class is a little looser than the v3 type II because it allows URIs as well as registered OIDs or GUIDs. Also maps to Role[classCode=IDENT]
* **servd: **Identifier
* **workflow: **Event.identifier
* **w5: **FiveWs.identifier
* **fhircomposition: **Composition.identifier
* **v2: **TXA-12
* **rim: **.id
* **xds: **DocumentEntry.uniqueId
* **cda: **ClinicalDocument/id

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): identifier
  * C: SΣ
  * : 0..*
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [Identifier](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Identifier.json)
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.identifier```**Short description**Other identifiers for the document**Definition**Other identifiers associated with the document, including version independent identifiers.**Data type**[Identifier](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Identifier.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **v2: **CX / EI (occasionally, more often EI maps to a resource id or a URL)
* **rim: **II - The Identifier class is a little looser than the v3 type II because it allows URIs as well as registered OIDs or GUIDs. Also maps to Role[classCode=IDENT]
* **servd: **Identifier
* **workflow: **Event.identifier
* **w5: **FiveWs.identifier
* **v2: **TXA-16?
* **rim: **.id / .setId
* **xds: **DocumentEntry.entryUUID

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): status
  * C: SΣ?!
  * : 1..1
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [code](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-code.json)Binding
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.status```**Short description**current | superseded | entered-in-error**Definition**The status of this document reference.**Comments**This is the status of the DocumentReference object, which might be independent from the docStatus element.This element is labeled as a modifier because the status contains the codes that mark the document or reference as not currently valid.**Data type**[code](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-code.json)**Binding**The status of the document reference.[DocumentReferenceStatus](https://simplifier.net/resolve?scope=package:hl7.fhir.r5.core@5.0.0&filepath=package/ValueSet-document-reference-status.json) ([required](http://hl7.org/fhir/r4/terminologies.html#required))**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **workflow: **Event.status
* **w5: **FiveWs.status
* **v2: **TXA-19
* **rim: **interim: .completionCode="IN" & ./statusCode[isNormalDatatype()]="active"; final: .completionCode="AU" && ./statusCode[isNormalDatatype()]="complete" and not(./inboundRelationship[typeCode="SUBJ" and isNormalActRelationship()]/source[subsumesCode("ActClass#CACT") and moodCode="EVN" and domainMember("ReviseDocument", code) and isNormalAct()]); amended: .completionCode="AU" && ./statusCode[isNormalDatatype()]="complete" and ./inboundRelationship[typeCode="SUBJ" and isNormalActRelationship()]/source[subsumesCode("ActClass#CACT") and moodCode="EVN" and domainMember("ReviseDocument", code) and isNormalAct() and statusCode="completed"]; withdrawn : .completionCode=NI && ./statusCode[isNormalDatatype()]="obsolete"
* **xds: **DocumentEntry.availabilityStatus

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): docStatus
  * C: Σ
  * : 0..1
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [code](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-code.json)Binding
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.docStatus```**Short description**preliminary | final | amended | entered-in-error**Definition**The status of the underlying document.**Comments**The document that is pointed to might be in various lifecycle states.**Data type**[code](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-code.json)**Binding**Status of the underlying document.[CompositionStatus](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/ValueSet-composition-status.json) ([required](http://hl7.org/fhir/r4/terminologies.html#required))**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **w5: **FiveWs.status
* **fhircomposition: **Composition.status
* **v2: **TXA-17
* **rim: **.statusCode

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): type
  * C: SΣ
  * : 1..1
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json)Binding
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: **Element id**```DocumentReference.type```**Short description**Kind of document (LOINC if possible)**Definition**Specifies the particular kind of document referenced (e.g. History and Physical, Discharge Summary, Progress Note). This usually equates to the purpose of making the document referenced.**Comments**Key metadata element describing the document that describes he exact type of document. Helps humans to assess whether the document is of interest when viewing a list of documents.**Data type**[CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json)**Binding**All LOINC values whose SCALE is "Doc" in the LOINC database and the HL7 v3 Code System NullFlavor concept 'unknown'[MentalHealthClinicalNoteTypes](ig-technical_artifacts-artifacts-valueset-mental-health-clinical-note-types.md) ([required](http://hl7.org/fhir/r4/terminologies.html#required))**Binding extensions**

**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **v2: **CE/CNE/CWE
* **rim: **CD
* **orim: **fhir:CodeableConcept rdfs:subClassOf dt:CD
* **workflow: **Event.code
* **w5: **FiveWs.class
* **fhircomposition: **Composition.type
* **v2: **TXA-2
* **rim: **./code
* **xds: **DocumentEntry.type
* **cda: **ClinicalDocument/code/@code The typeCode should be mapped from the ClinicalDocument/code element to a set of document type codes configured in the affinity domain. One suggested coding system to use for typeCode is LOINC, in which case the mapping step can be omitted.

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): category
  * C: SΣ
  * : 1..*
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json)
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.category```**Short description**Categorization of document**Alternate names**claxs**Definition**A categorization for the type of document referenced - helps for indexing and searching. This may be implied by or derived from the code specified in the DocumentReference.type.**Comments**Key metadata element describing the the category or classification of the document. This is a broader perspective that groups similar documents based on how they would be used. This is a primary key used in searching.**Data type**[CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json)**Slicing**Unordered, Open, by $this(Pattern)**Binding**High-level kind of a clinical document at a macro level.[DocumentClassValueSet](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/ValueSet-document-classcodes.json) ([example](http://hl7.org/fhir/r4/terminologies.html#example))**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **v2: **CE/CNE/CWE
* **rim: **CD
* **orim: **fhir:CodeableConcept rdfs:subClassOf dt:CD
* **w5: **FiveWs.class
* **fhircomposition: **Composition.class
* **rim: **.outboundRelationship[typeCode="COMP].target[classCode="LIST", moodCode="EVN"].code
* **xds: **DocumentEntry.class
* **cda: **Derived from a mapping of /ClinicalDocument/code/@code to an Affinity Domain specified coded value to use and coding system. Affinity Domains are encouraged to use the appropriate value for Type of Service, based on the LOINC Type of Service (see Page 53 of the LOINC User's Manual). Must be consistent with /ClinicalDocument/code/@code

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): uscore
  * C: Σ
  * : 0..*
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json)Binding
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.category:uscore```**Short description**𝗔𝗗𝗗𝗜𝗧𝗜𝗢𝗡𝗔𝗟 𝗨𝗦𝗖𝗗𝗜: Categorization of document**Alternate names**claxs**Definition**A categorization for the type of document referenced - helps for indexing and searching. This may be implied by or derived from the code specified in the DocumentReference.type.**Comments**Key metadata element describing the the category or classification of the document. This is a broader perspective that groups similar documents based on how they would be used. This is a primary key used in searching.**Data type**[CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json)**Binding**The US Core DocumentReferences Type Value Set is a "starter set" of categories supported for fetching and storing clinical notes. Note that other codes are permitted, see [Required Bindings When Slicing by Value Sets](general-requirements.html#required-bindings-when-slicing-by-valuesets)[USCoreDocumentReferenceCategory](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/ValueSet-us-core-documentreference-category.json) ([required](http://hl7.org/fhir/r4/terminologies.html#required))**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **v2: **CE/CNE/CWE
* **rim: **CD
* **orim: **fhir:CodeableConcept rdfs:subClassOf dt:CD
* **w5: **FiveWs.class
* **fhircomposition: **Composition.class
* **rim: **.outboundRelationship[typeCode="COMP].target[classCode="LIST", moodCode="EVN"].code
* **xds: **DocumentEntry.class
* **cda: **Derived from a mapping of /ClinicalDocument/code/@code to an Affinity Domain specified coded value to use and coding system. Affinity Domains are encouraged to use the appropriate value for Type of Service, based on the LOINC Type of Service (see Page 53 of the LOINC User's Manual). Must be consistent with /ClinicalDocument/code/@code

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): subject
  * C: SΣC
  * : 1..1
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([Device](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Device.json) | [Group](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Group.json) | [Practitioner](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Practitioner.json) | [USCorePatientProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-patient.json) S )
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.subject```**Short description**Who/what is the subject of the document**Definition**Who or what the document is about. The document can be about a person, (patient or healthcare practitioner), a device (e.g. a machine) or even a group of subjects (such as a document about a herd of farm animals, or a set of patients that share a common exposure).**Comments**References SHALL be a reference to an actual FHIR resource, and SHALL be resolveable (allowing for access control, temporary unavailability, etc.). Resolution can be either by retrieval from the URL, or, where applicable by resource type, by treating an absolute reference as a canonical URL and looking it up in a local registry/repository.**Data type**[Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([Device](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Device.json) | [Group](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Group.json) | [Practitioner](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Practitioner.json) | [USCorePatientProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-patient.json) S )**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ref-1: **SHALL have a contained resource if a local reference is provided
`reference.exists() implies (reference.startsWith('#').not() or (reference.substring(1).trace('url') in %rootResource.contained.id.trace('ids')) or (reference='#' and %rootResource!=%resource))`
**Mappings*** **rim: **n/a
* **rim: **The target of a resource reference is a RIM entry point (Act, Role, or Entity)
* **workflow: **Event.subject
* **w5: **FiveWs.subject[x]
* **fhircomposition: **Composition.subject
* **v2: **PID-3 (No standard way to define a Practitioner or Group subject in HL7 v2 MDM message)
* **rim: **.participation[typeCode="SBJ"].role[typeCode="PAT"]
* **xds: **DocumentEntry.patientId
* **cda: **ClinicalDocument/recordTarget/
* **w5: **FiveWs.subject

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): date
  * C: SΣ
  * : 0..1
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [instant](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-instant.json)
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.date```**Short description**When this document reference was created**Alternate names**indexed**Definition**When the document reference was created.**Comments**Referencing/indexing time is used for tracking, organizing versions and searching.**Data type**[instant](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-instant.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **workflow: **Event.occurrence[x]
* **w5: **FiveWs.recorded
* **fhircomposition: **Composition.date
* **rim: **.availabilityTime[type="TS"]

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): author
  * C: SΣC
  * : 0..*
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([Device](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Device.json) | [USCoreOrganizationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-organization.json) | [USCorePatientProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-patient.json) | [USCorePractitionerProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-practitioner.json) S  | [USCorePractitionerRoleProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-practitionerrole.json) | [USCoreRelatedPersonProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-relatedperson.json))
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.author```**Short description**Who and/or what authored the document**Definition**Identifies who is responsible for adding the information to the document.**Comments**Not necessarily who did the actual data entry (i.e. typist) or who was the source (informant).**Data type**[Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([Device](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Device.json) | [USCoreOrganizationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-organization.json) | [USCorePatientProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-patient.json) | [USCorePractitionerProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-practitioner.json) S  | [USCorePractitionerRoleProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-practitionerrole.json) | [USCoreRelatedPersonProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-relatedperson.json))**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ref-1: **SHALL have a contained resource if a local reference is provided
`reference.exists() implies (reference.startsWith('#').not() or (reference.substring(1).trace('url') in %rootResource.contained.id.trace('ids')) or (reference='#' and %rootResource!=%resource))`
**Mappings*** **rim: **n/a
* **rim: **The target of a resource reference is a RIM entry point (Act, Role, or Entity)
* **workflow: **Event.performer.actor
* **fhircomposition: **Composition.author
* **v2: **TXA-9 (No standard way to indicate a Device in HL7 v2 MDM message)
* **rim: **.participation[typeCode="AUT"].role[classCode="ASSIGNED"]
* **xds: **DocumentEntry.author
* **cda: **ClinicalDocument/author

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): authenticator
  * C: C
  * : 0..1
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([Organization](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Organization.json) | [Practitioner](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Practitioner.json) | [PractitionerRole](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-PractitionerRole.json))
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.authenticator```**Short description**Who/what authenticated the document**Definition**Which person or organization authenticates that this document is valid.**Comments**Represents a participant within the author institution who has legally authenticated or attested the document. Legal authentication implies that a document has been signed manually or electronically by the legal Authenticator.**Data type**[Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([Organization](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Organization.json) | [Practitioner](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Practitioner.json) | [PractitionerRole](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-PractitionerRole.json))**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ref-1: **SHALL have a contained resource if a local reference is provided
`reference.exists() implies (reference.startsWith('#').not() or (reference.substring(1).trace('url') in %rootResource.contained.id.trace('ids')) or (reference='#' and %rootResource!=%resource))`
**Mappings*** **rim: **n/a
* **rim: **The target of a resource reference is a RIM entry point (Act, Role, or Entity)
* **workflow: **Event.performer.actor
* **w5: **FiveWs.witness
* **fhircomposition: **Composition.attester
* **v2: **TXA-10
* **rim: **.participation[typeCode="AUTHEN"].role[classCode="ASSIGNED"]
* **xds: **DocumentEntry.legalAuthenticator
* **cda: **ClinicalDocument/legalAuthenticator

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): custodian
  * C: C
  * : 0..1
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([Organization](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Organization.json))
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.custodian```**Short description**Organization which maintains the document**Definition**Identifies the organization or group who is responsible for ongoing maintenance of and access to the document.**Comments**Identifies the logical organization (software system, vendor, or department) to go to find the current version, where to report issues, etc. This is different from the physical location (URL, disk drive, or server) of the document, which is the technical location of the document, which host may be delegated to the management of some other organization.**Data type**[Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([Organization](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Organization.json))**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ref-1: **SHALL have a contained resource if a local reference is provided
`reference.exists() implies (reference.startsWith('#').not() or (reference.substring(1).trace('url') in %rootResource.contained.id.trace('ids')) or (reference='#' and %rootResource!=%resource))`
**Mappings*** **rim: **n/a
* **rim: **The target of a resource reference is a RIM entry point (Act, Role, or Entity)
* **workflow: **Event.performer.actor
* **fhircomposition: **Composition.custodian
* **rim: **.participation[typeCode="RCV"].role[classCode="CUST"].scoper[classCode="ORG" and determinerCode="INST"]

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): relatesTo
  * C: Σ
  * : 0..*
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [BackboneElement](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-BackboneElement.json)
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.relatesTo```**Short description**Relationships to other documents**Definition**Relationships that this document has with other document references that already exist.**Comments**This element is labeled as a modifier because documents that append to other documents are incomplete on their own.**Data type**[BackboneElement](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-BackboneElement.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **fhircomposition: **Composition.relatesTo
* **rim: **.outboundRelationship
* **xds: **DocumentEntry Associations

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): id
  * C: 
  * : 0..1
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json)
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.relatesTo.id```**Short description**Unique id for inter-element referencing**Definition**Unique id for the element within a resource (for internal references). This may be any string value that does not contain spaces.**Data type**[string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json)**Mappings*** **rim: **n/a

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): extension
  * C: C
  * : 0..*
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.relatesTo.extension```**Short description**Additional content defined by implementations**Alternate names**extensions, user content**Definition**May be used to represent additional information that is not part of the basic definition of the element. To make the use of extensions safe and manageable, there is a strict set of governance applied to the definition and use of extensions. Though any implementer can define an extension, there is a set of requirements that SHALL be met as part of the definition of the extension.**Comments**There can be no stigma associated with the use of extensions by any application, project, or standard - regardless of the institution or jurisdiction that uses or defines the extensions. The use of extensions is what allows the FHIR specification to retain a core level of simplicity for everyone.**Data type**[Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)**Slicing**Unordered, Open, by url(Value)Extensions are always sliced by (at least) url**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
**Mappings*** **rim: **n/a
* **rim: **N/A

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): modifierExtension
  * C: Σ?!C
  * : 0..*
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.relatesTo.modifierExtension```**Short description**Extensions that cannot be ignored even if unrecognized**Alternate names**extensions, user content, modifiers**Definition**May be used to represent additional information that is not part of the basic definition of the element and that modifies the understanding of the element in which it is contained and/or the understanding of the containing element's descendants. Usually modifier elements provide negation or qualification. To make the use of extensions safe and manageable, there is a strict set of governance applied to the definition and use of extensions. Though any implementer can define an extension, there is a set of requirements that SHALL be met as part of the definition of the extension. Applications processing a resource are required to check for modifier extensions.Modifier extensions SHALL NOT change the meaning of any elements on Resource or DomainResource (including cannot change the meaning of modifierExtension itself).**Requirements**Modifier extensions allow for extensions that **cannot** be safely ignored to be clearly distinguished from the vast majority of extensions which can be safely ignored. This promotes interoperability by eliminating the need for implementers to prohibit the presence of extensions. For further information, see the [definition of modifier extensions](http://hl7.org/fhir/R4/extensibility.html#modifierExtension).**Comments**There can be no stigma associated with the use of extensions by any application, project, or standard - regardless of the institution or jurisdiction that uses or defines the extensions. The use of extensions is what allows the FHIR specification to retain a core level of simplicity for everyone.**Data type**[Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
**Mappings*** **rim: **n/a
* **rim: **N/A

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): code
  * C: Σ
  * : 1..1
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [code](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-code.json)Binding
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.relatesTo.code```**Short description**replaces | transforms | signs | appends**Definition**The type of relationship that this document has with anther document.**Comments**If this document appends another document, then the document cannot be fully understood without also accessing the referenced document.**Data type**[code](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-code.json)**Binding**The type of relationship between documents.[DocumentRelationshipType](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/ValueSet-document-relationship-type.json) ([required](http://hl7.org/fhir/r4/terminologies.html#required))**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **fhircomposition: **Composition.relatesTo.code
* **rim: **.outboundRelationship.typeCode
* **xds: **DocumentEntry Associations type

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): target
  * C: ΣC
  * : 1..1
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json))
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.relatesTo.target```**Short description**Target of the relationship**Definition**The target document of this relationship.**Comments**References SHALL be a reference to an actual FHIR resource, and SHALL be resolveable (allowing for access control, temporary unavailability, etc.). Resolution can be either by retrieval from the URL, or, where applicable by resource type, by treating an absolute reference as a canonical URL and looking it up in a local registry/repository.**Data type**[Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json))**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ref-1: **SHALL have a contained resource if a local reference is provided
`reference.exists() implies (reference.startsWith('#').not() or (reference.substring(1).trace('url') in %rootResource.contained.id.trace('ids')) or (reference='#' and %rootResource!=%resource))`
**Mappings*** **rim: **n/a
* **rim: **The target of a resource reference is a RIM entry point (Act, Role, or Entity)
* **fhircomposition: **Composition.relatesTo.target
* **rim: **.target[classCode="DOC", moodCode="EVN"].id
* **xds: **DocumentEntry Associations reference

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): description
  * C: Σ
  * : 0..1
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json)
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.description```**Short description**Human-readable description**Definition**Human-readable description of the source document.**Requirements**Helps humans to assess whether the document is of interest.**Comments**What the document is about, a terse summary of the document.**Data type**[string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **v2: **TXA-25
* **rim: **.outboundRelationship[typeCode="SUBJ"].target.text
* **xds: **DocumentEntry.comments

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): securityLabel
  * C: Σ
  * : 0..*
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json)Binding
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.securityLabel```**Short description**Document security-tags**Definition**A set of Security-Tag codes specifying the level of privacy/security of the Document. Note that DocumentReference.meta.security contains the security labels of the "reference" to the document, while DocumentReference.securityLabel contains a snapshot of the security labels on the document the reference refers to.**Requirements**Use of the Health Care Privacy/Security Classification (HCS) system of security-tag use is recommended.**Comments**The confidentiality codes can carry multiple vocabulary items. HL7 has developed an understanding of security and privacy tags that might be desirable in a Document Sharing environment, called HL7 Healthcare Privacy and Security Classification System (HCS). The following specification is recommended but not mandated, as the vocabulary bindings are an administrative domain responsibility. The use of this method is up to the policy domain such as the XDS Affinity Domain or other Trust Domain where all parties including sender and recipients are trusted to appropriately tag and enforce.In the HL7 Healthcare Privacy and Security Classification (HCS) there are code systems specific to Confidentiality, Sensitivity, Integrity, and Handling Caveats. Some values would come from a local vocabulary as they are related to workflow roles and special projects.**Data type**[CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json)**Binding**Security Labels from the Healthcare Privacy and Security Classification System.[AllSecurityLabels](https://simplifier.net/resolve?scope=package:hl7.fhir.r5.core@5.0.0&filepath=package/ValueSet-security-labels.json) ([extensible](http://hl7.org/fhir/r4/terminologies.html#extensible))**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **v2: **CE/CNE/CWE
* **rim: **CD
* **orim: **fhir:CodeableConcept rdfs:subClassOf dt:CD
* **fhircomposition: **Composition.confidentiality, Composition.meta.security
* **v2: **TXA-18
* **rim: **.confidentialityCode
* **xds: **DocumentEntry.confidentialityCode
* **cda: **ClinicalDocument/confidentialityCode/@code

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): content
  * C: SΣ
  * : 1..*
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [BackboneElement](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-BackboneElement.json)
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.content```**Short description**Document referenced**Definition**The document and format referenced. There may be multiple content element repetitions, each with a different format.**Data type**[BackboneElement](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-BackboneElement.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **fhircomposition: **Bundle(Composition+*)
* **rim: **document.text

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): id
  * C: 
  * : 0..1
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json)
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.content.id```**Short description**Unique id for inter-element referencing**Definition**Unique id for the element within a resource (for internal references). This may be any string value that does not contain spaces.**Data type**[string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json)**Mappings*** **rim: **n/a

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): extension
  * C: C
  * : 0..*
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.content.extension```**Short description**Additional content defined by implementations**Alternate names**extensions, user content**Definition**May be used to represent additional information that is not part of the basic definition of the element. To make the use of extensions safe and manageable, there is a strict set of governance applied to the definition and use of extensions. Though any implementer can define an extension, there is a set of requirements that SHALL be met as part of the definition of the extension.**Comments**There can be no stigma associated with the use of extensions by any application, project, or standard - regardless of the institution or jurisdiction that uses or defines the extensions. The use of extensions is what allows the FHIR specification to retain a core level of simplicity for everyone.**Data type**[Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)**Slicing**Unordered, Open, by url(Value)Extensions are always sliced by (at least) url**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
**Mappings*** **rim: **n/a
* **rim: **N/A

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): modifierExtension
  * C: Σ?!C
  * : 0..*
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.content.modifierExtension```**Short description**Extensions that cannot be ignored even if unrecognized**Alternate names**extensions, user content, modifiers**Definition**May be used to represent additional information that is not part of the basic definition of the element and that modifies the understanding of the element in which it is contained and/or the understanding of the containing element's descendants. Usually modifier elements provide negation or qualification. To make the use of extensions safe and manageable, there is a strict set of governance applied to the definition and use of extensions. Though any implementer can define an extension, there is a set of requirements that SHALL be met as part of the definition of the extension. Applications processing a resource are required to check for modifier extensions.Modifier extensions SHALL NOT change the meaning of any elements on Resource or DomainResource (including cannot change the meaning of modifierExtension itself).**Requirements**Modifier extensions allow for extensions that **cannot** be safely ignored to be clearly distinguished from the vast majority of extensions which can be safely ignored. This promotes interoperability by eliminating the need for implementers to prohibit the presence of extensions. For further information, see the [definition of modifier extensions](http://hl7.org/fhir/R4/extensibility.html#modifierExtension).**Comments**There can be no stigma associated with the use of extensions by any application, project, or standard - regardless of the institution or jurisdiction that uses or defines the extensions. The use of extensions is what allows the FHIR specification to retain a core level of simplicity for everyone.**Data type**[Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
**Mappings*** **rim: **n/a
* **rim: **N/A

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): attachment
  * C: SΣC
  * : 1..1
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [Attachment](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Attachment.json)
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.content.attachment```**Short description**Where to access the document**Definition**The document and format referenced.**Comments**If there are multiple `DocumentReference.content` element repetitions, these **SHALL** all represent the same document in different format or attachment metadata. The content element **SHALL NOT** contain different versions of the same content. For version handling use multiple DocumentReferences with `DocumentReference.relatesTo`.**Data type**[Attachment](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Attachment.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **att-1: **If the Attachment has data, it SHALL have a contentType
`data.empty() or contentType.exists()`
* **us-core-6: **DocumentReference.content.attachment.url or DocumentReference.content.attachment.data or both SHALL be present.
`url.exists() or data.exists()`
**Mappings*** **rim: **n/a
* **v2: **ED/RP
* **rim: **ED
* **fhircomposition: **Composition.language, Composition.title, Composition.date
* **v2: **TXA-3 for mime type
* **rim: **document.text
* **xds: **DocumentEntry.mimeType, DocumentEntry.languageCode, DocumentEntry.URI, DocumentEntry.size, DocumentEntry.hash, DocumentEntry.title, DocumentEntry.creationTime
* **cda: **ClinicalDocument/languageCode, ClinicalDocument/title, ClinicalDocument/date

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): id
  * C: 
  * : 0..1
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json)
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.content.attachment.id```**Short description**Unique id for inter-element referencing**Definition**Unique id for the element within a resource (for internal references). This may be any string value that does not contain spaces.**Data type**[string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json)**Mappings*** **rim: **n/a

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): extension
  * C: C
  * : 0..*
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.content.attachment.extension```**Short description**Additional content defined by implementations**Alternate names**extensions, user content**Definition**May be used to represent additional information that is not part of the basic definition of the element. To make the use of extensions safe and manageable, there is a strict set of governance applied to the definition and use of extensions. Though any implementer can define an extension, there is a set of requirements that SHALL be met as part of the definition of the extension.**Comments**There can be no stigma associated with the use of extensions by any application, project, or standard - regardless of the institution or jurisdiction that uses or defines the extensions. The use of extensions is what allows the FHIR specification to retain a core level of simplicity for everyone.**Data type**[Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)**Slicing**Unordered, Open, by url(Value)Extensions are always sliced by (at least) url**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
**Mappings*** **rim: **n/a
* **rim: **N/A

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): contentType
  * C: SΣ
  * : 0..1
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [code](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-code.json)Binding
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.content.attachment.contentType```**Short description**Mime type of the content, with charset etc.**Definition**Identifies the type of the data in the attachment and allows a method to be chosen to interpret or render the data. Includes mime type parameters such as charset where appropriate.**Requirements**Processors of the data need to be able to know how to interpret the data.**Comments**Note that FHIR strings SHALL NOT exceed 1MB in size**Data type**[code](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-code.json)**Binding**The mime type of an attachment. Any valid mime type is allowed.[Mime Types](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/ValueSet-mimetypes.json) ([required](http://hl7.org/fhir/r4/terminologies.html#required))**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Examples**General```text/plain; charset=UTF-8, image/png```**Mappings*** **rim: **n/a
* **v2: **ED.2+ED.3/RP.2+RP.3. Note conversion may be needed if old style values are being used
* **rim: **./mediaType, ./charset

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): language
  * C: Σ
  * : 0..1
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [code](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-code.json)Binding
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.content.attachment.language```**Short description**Human language of the content (BCP-47)**Definition**The human language of the content. The value can be any valid value according to BCP 47.**Requirements**Users need to be able to choose between the languages in a set of attachments.**Comments**Note that FHIR strings SHALL NOT exceed 1MB in size**Data type**[code](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-code.json)**Binding**A human language.[CommonLanguages](https://simplifier.net/resolve?scope=package:hl7.fhir.r5.core@5.0.0&filepath=package/ValueSet-languages.json) ([preferred](http://hl7.org/fhir/r4/terminologies.html#preferred))**Binding extensions**

**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Examples**General```en-AU```**Mappings*** **rim: **n/a
* **rim: **./language

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): data
  * C: SC
  * : 0..1
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [base64Binary](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-base64Binary.json)
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.content.attachment.data```**Short description**Data inline, base64ed**Definition**The actual data of the attachment - a sequence of bytes, base64 encoded.**Requirements**The data needs to able to be transmitted inline.**Comments**The base64-encoded data SHALL be expressed in the same character set as the base resource XML or JSON.**Data type**[base64Binary](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-base64Binary.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1**, **us-core-6****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **v2: **ED.5
* **rim: **./data

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): url
  * C: SΣC
  * : 0..1
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [url](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-url.json)
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.content.attachment.url```**Short description**Uri where the data can be found**Definition**A location where the data can be accessed.**Requirements**The data needs to be transmitted by reference.**Comments**If both data and url are provided, the url SHALL point to the same content as the data contains. Urls may be relative references or may reference transient locations such as a wrapping envelope using cid: though this has ramifications for using signatures. Relative URLs are interpreted relative to the service url, like a resource reference, rather than relative to the resource itself. If a URL is provided, it SHALL resolve to actual data.**Data type**[url](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-url.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1**, **us-core-6****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Examples**General```http://www.acme.com/logo-small.png```**Mappings*** **rim: **n/a
* **v2: **RP.1+RP.2 - if they refer to a URL (see v2.6)
* **rim: **./reference/literal

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): size
  * C: Σ
  * : 0..1
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [unsignedInt](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-unsignedInt.json)
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.content.attachment.size```**Short description**Number of bytes of content (if url provided)**Definition**The number of bytes of data that make up this attachment (before base64 encoding, if that is done).**Requirements**Representing the size allows applications to determine whether they should fetch the content automatically in advance, or refuse to fetch it at all.**Comments**The number of bytes is redundant if the data is provided as a base64binary, but is useful if the data is provided as a url reference.**Data type**[unsignedInt](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-unsignedInt.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **rim: **N/A (needs data type R3 proposal)

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): hash
  * C: Σ
  * : 0..1
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [base64Binary](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-base64Binary.json)
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.content.attachment.hash```**Short description**Hash of the data (sha-1, base64ed)**Definition**The calculated hash of the data using SHA-1. Represented using base64.**Requirements**Included so that applications can verify that the contents of a location have not changed due to technical failures (e.g., storage rot, transport glitch, incorrect version).**Comments**The hash is calculated on the data prior to base64 encoding, if the data is based64 encoded. The hash is not intended to support digital signatures. Where protection against malicious threats a digital signature should be considered, see [Provenance.signature](http://hl7.org/fhir/R4/provenance-definitions.html#Provenance.signature) for mechanism to protect a resource with a digital signature.**Data type**[base64Binary](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-base64Binary.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **rim: **.integrityCheck[parent::ED/integrityCheckAlgorithm="SHA-1"]

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): title
  * C: Σ
  * : 0..1
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json)
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.content.attachment.title```**Short description**Label to display in place of the data**Definition**A label or set of text to display in place of the data.**Requirements**Applications need a label to display to a human user in place of the actual data if the data cannot be rendered or perceived by the viewer.**Comments**Note that FHIR strings SHALL NOT exceed 1MB in size**Data type**[string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Examples**General```Official Corporate Logo```**Mappings*** **rim: **n/a
* **rim: **./title/data

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): creation
  * C: Σ
  * : 0..1
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [dateTime](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-dateTime.json)
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.content.attachment.creation```**Short description**Date attachment was first created**Definition**The date that the attachment was first created.**Requirements**This is often tracked as an integrity issue for use of the attachment.**Data type**[dateTime](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-dateTime.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **rim: **N/A (needs data type R3 proposal)

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): format
  * C: SΣ
  * : 0..1
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [Coding](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Coding.json)Binding
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.content.format```**Short description**Format/content rules for the document**Definition**An identifier of the document encoding, structure, and template that the document conforms to beyond the base format indicated in the mimeType.**Comments**Note that while IHE mostly issues URNs for format types, not all documents can be identified by a URI.**Data type**[Coding](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Coding.json)**Binding**Document Format Codes.[HL7FormatCodes](https://simplifier.net/resolve?scope=package:hl7.terminology.r4@6.2.0&filepath=package/ValueSet-v3-HL7FormatCodes.json) ([extensible](http://hl7.org/fhir/r4/terminologies.html#extensible))**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **v2: **CE/CNE/CWE subset one of the sets of component 1-3 or 4-6
* **rim: **CV
* **orim: **fhir:Coding rdfs:subClassOf dt:CDCoding
* **fhircomposition: **Composition.meta.profile
* **rim: **document.text
* **xds: **DocumentEntry.formatCode
* **cda: **derived from the IHE Profile or Implementation Guide templateID

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): context
  * C: SΣ
  * : 0..1
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [BackboneElement](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-BackboneElement.json)
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.context```**Short description**Clinical context of document**Definition**The clinical context in which the document was prepared.**Comments**These values are primarily added to help with searching for interesting/relevant documents.**Data type**[BackboneElement](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-BackboneElement.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **rim: **outboundRelationship[typeCode="SUBJ"].target[classCode<'ACT']

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): id
  * C: 
  * : 0..1
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json)
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.context.id```**Short description**Unique id for inter-element referencing**Definition**Unique id for the element within a resource (for internal references). This may be any string value that does not contain spaces.**Data type**[string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json)**Mappings*** **rim: **n/a

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): extension
  * C: C
  * : 0..*
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.context.extension```**Short description**Additional content defined by implementations**Alternate names**extensions, user content**Definition**May be used to represent additional information that is not part of the basic definition of the element. To make the use of extensions safe and manageable, there is a strict set of governance applied to the definition and use of extensions. Though any implementer can define an extension, there is a set of requirements that SHALL be met as part of the definition of the extension.**Comments**There can be no stigma associated with the use of extensions by any application, project, or standard - regardless of the institution or jurisdiction that uses or defines the extensions. The use of extensions is what allows the FHIR specification to retain a core level of simplicity for everyone.**Data type**[Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)**Slicing**Unordered, Open, by url(Value)Extensions are always sliced by (at least) url**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
**Mappings*** **rim: **n/a
* **rim: **N/A

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): modifierExtension
  * C: Σ?!C
  * : 0..*
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.context.modifierExtension```**Short description**Extensions that cannot be ignored even if unrecognized**Alternate names**extensions, user content, modifiers**Definition**May be used to represent additional information that is not part of the basic definition of the element and that modifies the understanding of the element in which it is contained and/or the understanding of the containing element's descendants. Usually modifier elements provide negation or qualification. To make the use of extensions safe and manageable, there is a strict set of governance applied to the definition and use of extensions. Though any implementer can define an extension, there is a set of requirements that SHALL be met as part of the definition of the extension. Applications processing a resource are required to check for modifier extensions.Modifier extensions SHALL NOT change the meaning of any elements on Resource or DomainResource (including cannot change the meaning of modifierExtension itself).**Requirements**Modifier extensions allow for extensions that **cannot** be safely ignored to be clearly distinguished from the vast majority of extensions which can be safely ignored. This promotes interoperability by eliminating the need for implementers to prohibit the presence of extensions. For further information, see the [definition of modifier extensions](http://hl7.org/fhir/R4/extensibility.html#modifierExtension).**Comments**There can be no stigma associated with the use of extensions by any application, project, or standard - regardless of the institution or jurisdiction that uses or defines the extensions. The use of extensions is what allows the FHIR specification to retain a core level of simplicity for everyone.**Data type**[Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ext-1: **Must have either extensions or value[x], not both
`extension.exists() != value.exists()`
**Mappings*** **rim: **n/a
* **rim: **N/A

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): encounter
  * C: SC
  * : 0..1
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([USCoreEncounterProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-encounter.json))
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.context.encounter```**Short description**Context of the document content**Definition**Describes the clinical encounter or type of care that the document content is associated with.**Comments**References SHALL be a reference to an actual FHIR resource, and SHALL be resolveable (allowing for access control, temporary unavailability, etc.). Resolution can be either by retrieval from the URL, or, where applicable by resource type, by treating an absolute reference as a canonical URL and looking it up in a local registry/repository.**Data type**[Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([USCoreEncounterProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-encounter.json))**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ref-1: **SHALL have a contained resource if a local reference is provided
`reference.exists() implies (reference.startsWith('#').not() or (reference.substring(1).trace('url') in %rootResource.contained.id.trace('ids')) or (reference='#' and %rootResource!=%resource))`
**Mappings*** **rim: **n/a
* **rim: **The target of a resource reference is a RIM entry point (Act, Role, or Entity)
* **workflow: **Event.context
* **w5: **FiveWs.context
* **fhircomposition: **Composition.encounter
* **rim: **unique(highest(./outboundRelationship[typeCode="SUBJ" and isNormalActRelationship()], priorityNumber)/target[moodCode="EVN" and classCode=("ENC", "PCPR") and isNormalAct])

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): event
  * C: 
  * : 0..*
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json)
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.context.event```**Short description**Main clinical acts documented**Definition**This list of codes represents the main clinical acts, such as a colonoscopy or an appendectomy, being documented. In some cases, the event is inherent in the type Code, such as a "History and Physical Report" in which the procedure being documented is necessarily a "History and Physical" act.**Comments**An event can further specialize the act inherent in the type, such as where it is simply "Procedure Report" and the procedure was a "colonoscopy". If one or more event codes are included, they shall not conflict with the values inherent in the class or type elements as such a conflict would create an ambiguous situation.**Data type**[CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json)**Binding**This list of codes represents the main clinical acts being documented.[ActCode](https://simplifier.net/resolve?scope=package:hl7.terminology.r4@6.2.0&filepath=package/ValueSet-v3-ActCode.json) ([example](http://hl7.org/fhir/r4/terminologies.html#example))**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **v2: **CE/CNE/CWE
* **rim: **CD
* **orim: **fhir:CodeableConcept rdfs:subClassOf dt:CD
* **fhircomposition: **Composition.event.code
* **rim: **.code
* **xds: **DocumentEntry.eventCodeList

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): period
  * C: SΣC
  * : 0..1
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [Period](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Period.json)
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.context.period```**Short description**Time of service that is being documented**Definition**The time period over which the service that is described by the document was provided.**Comments**A Period specifies a range of time; the context of use will specify whether the entire range applies (e.g. "the patient was an inpatient of the hospital for this time range") or one value from the range applies (e.g. "give to the patient between these two times").Period is not used for a duration (a measure of elapsed time). See [Duration](http://hl7.org/fhir/R4/datatypes.html#Duration).**Data type**[Period](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Period.json)**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **per-1: **If present, start SHALL have a lower value than end
`start.hasValue().not() or end.hasValue().not() or (start <= end)`
**Mappings*** **rim: **n/a
* **v2: **DR
* **rim: **IVL<TS>[lowClosed="true" and highClosed="true"] or URG<TS>[lowClosed="true" and highClosed="true"]
* **fhircomposition: **Composition.event.period
* **rim: **.effectiveTime
* **xds: **DocumentEntry.serviceStartTime, DocumentEntry.serviceStopTime
* **cda: **ClinicalDocument/documentationOf/ serviceEvent/effectiveTime/low/ @value --> ClinicalDocument/documentationOf/ serviceEvent/effectiveTime/high/ @value

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): facilityType
  * C: 
  * : 0..1
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json)
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.context.facilityType```**Short description**Kind of facility where patient was seen**Definition**The kind of facility where the patient was seen.**Comments**Not all terminology uses fit this general pattern. In some cases, models should not use CodeableConcept and use Coding directly and provide their own structure for managing text, codings, translations and the relationship between elements and pre- and post-coordination.**Data type**[CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json)**Binding**XDS Facility Type.[FacilityTypeCodeValueSet](https://simplifier.net/resolve?scope=package:hl7.fhir.r5.core@5.0.0&filepath=package/ValueSet-c80-facilitycodes.json) ([example](http://hl7.org/fhir/r4/terminologies.html#example))**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **v2: **CE/CNE/CWE
* **rim: **CD
* **orim: **fhir:CodeableConcept rdfs:subClassOf dt:CD
* **fhircomposition: **usually from a mapping to a local ValueSet
* **rim: **.participation[typeCode="LOC"].role[classCode="DSDLOC"].code
* **xds: **DocumentEntry.healthcareFacilityTypeCode
* **cda: **usually a mapping to a local ValueSet. Must be consistent with /clinicalDocument/code

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): practiceSetting
  * C: 
  * : 0..1
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json)
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.context.practiceSetting```**Short description**Additional details about where the content was created (e.g. clinical specialty)**Definition**This property may convey specifics about the practice setting where the content was created, often reflecting the clinical specialty.**Requirements**This is an important piece of metadata that providers often rely upon to quickly sort and/or filter out to find specific content.**Comments**This element should be based on a coarse classification system for the class of specialty practice. Recommend the use of the classification system for Practice Setting, such as that described by the Subject Matter Domain in LOINC.**Data type**[CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json)**Binding**Additional details about where the content was created (e.g. clinical specialty).[PracticeSettingCodeValueSet](https://simplifier.net/resolve?scope=package:hl7.fhir.r5.core@5.0.0&filepath=package/ValueSet-c80-practice-codes.json) ([example](http://hl7.org/fhir/r4/terminologies.html#example))**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
**Mappings*** **rim: **n/a
* **v2: **CE/CNE/CWE
* **rim: **CD
* **orim: **fhir:CodeableConcept rdfs:subClassOf dt:CD
* **fhircomposition: **usually from a mapping to a local ValueSet
* **rim: **.participation[typeCode="LOC"].role[classCode="DSDLOC"].code
* **xds: **DocumentEntry.practiceSettingCode
* **cda: **usually from a mapping to a local ValueSet

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): sourcePatientInfo
  * C: C
  * : 0..1
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([Patient](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Patient.json))
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.context.sourcePatientInfo```**Short description**Patient demographics from source**Definition**The Patient Information as known when the document was published. May be a reference to a version specific, or contained.**Comments**References SHALL be a reference to an actual FHIR resource, and SHALL be resolveable (allowing for access control, temporary unavailability, etc.). Resolution can be either by retrieval from the URL, or, where applicable by resource type, by treating an absolute reference as a canonical URL and looking it up in a local registry/repository.**Data type**[Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([Patient](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Patient.json))**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ref-1: **SHALL have a contained resource if a local reference is provided
`reference.exists() implies (reference.startsWith('#').not() or (reference.substring(1).trace('url') in %rootResource.contained.id.trace('ids')) or (reference='#' and %rootResource!=%resource))`
**Mappings*** **rim: **n/a
* **rim: **The target of a resource reference is a RIM entry point (Act, Role, or Entity)
* **fhircomposition: **Composition.subject
* **rim: **.participation[typeCode="SBJ"].role[typeCode="PAT"]
* **xds: **DocumentEntry.sourcePatientInfo, DocumentEntry.sourcePatientId
* **cda: **ClinicalDocument/recordTarget/

* **MentalHealthClinicalNotes** ([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)): related
  * C: C
  * : 0..*
  * [USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json): [Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([Resource](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Resource.json))
  * There are no (further) constraints on this element**Element id**```DocumentReference```**Short description**A reference to a document**Definition**A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text.**Comments**Usually, this is used for documents other than those defined by FHIR.**Data type**[USCoreDocumentReferenceProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-documentreference.json)**Constraints*** **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
**Mappings*** **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA: There are no (further) constraints on this element**Element id**```DocumentReference.context.related```**Short description**Related identifiers or resources**Definition**Related identifiers or resources associated with the DocumentReference.**Comments**May be identifiers or resources that caused the DocumentReference or referenced Document to be created.**Data type**[Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([Resource](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Resource.json))**Conditions**The cardinality or value of this element may be affected by these constraints: **ele-1****Constraints*** **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ref-1: **SHALL have a contained resource if a local reference is provided
`reference.exists() implies (reference.startsWith('#').not() or (reference.substring(1).trace('url') in %rootResource.contained.id.trace('ids')) or (reference='#' and %rootResource!=%resource))`
**Mappings*** **rim: **n/a
* **rim: **The target of a resource reference is a RIM entry point (Act, Role, or Entity)
* **fhircomposition: **Composition.event.detail
* **rim: **./outboundRelationship[typeCode="PERT" and isNormalActRelationship()] / target[isNormalAct]
* **xds: **DocumentEntry.referenceIdList
* **cda: **ClinicalDocument/relatedDocument


| | |
| :--- | :--- |
| DocumentReference | C |
| Short | A reference to a document |
| Definition | A reference to a document of any kind for any purpose. Provides metadata about the document so that the document can be discovered and managed. The scope of a document is any seralized object with a mime-type, so includes formal patient centric documents (CDA), cliical notes, scanned paper, and non-patient specific documents like policy text. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
| Comments | Usually, this is used for documents other than those defined by FHIR. |
| Constraints | * **dom-2: **If the resource is contained in another resource, it SHALL NOT contain nested Resources
`contained.contained.empty()`
* **dom-4: **If a resource is contained in another resource, it SHALL NOT have a meta.versionId or a meta.lastUpdated
`contained.meta.versionId.empty() and contained.meta.lastUpdated.empty()`
* **dom-3: **If the resource is contained in another resource, it SHALL be referred to from elsewhere in the resource or SHALL refer to the containing resource
`contained.where((('#'+id in (%resource.descendants().reference | %resource.descendants().as(canonical) | %resource.descendants().as(uri) | %resource.descendants().as(url))) or descendants().where(reference = '#').exists() or descendants().where(as(canonical) = '#').exists() or descendants().where(as(canonical) = '#').exists()).not()).trace('unmatched', id).empty()`
* **dom-6: **A resource should have narrative for robust management
`text.`div`.exists()`
* **dom-5: **If a resource is contained in another resource, it SHALL NOT have a security label
`contained.meta.security.empty()`
 |
| Mappings | * **rim: **Entity. Role, or Act
* **workflow: **Event
* **fhircomposition: **when describing a Composition
* **rim: **Document[classCode="DOC" and moodCode="EVN"]
* **cda: **when describing a CDA
 |
| DocumentReference.id | Σ |
| Short | Logical id of this artifact |
| Definition | The logical id of the resource, as used in the URL for the resource. Once assigned, this value never changes. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [id](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-id.json) |
| Summary | True |
| Comments | The only time that a resource does not have an id is when it is being submitted to the server using a create operation. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
 |
| DocumentReference.meta | Σ |
| Short | Metadata about the resource |
| Definition | The metadata about the resource. This is content that is maintained by the infrastructure. Changes to the content might not always be associated with version changes to the resource. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Meta](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Meta.json) |
| Summary | True |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **rim: **N/A
 |
| DocumentReference.implicitRules | Σ?! |
| Short | A set of rules under which this content was created |
| Definition | A reference to a set of rules that were followed when the resource was constructed, and which must be understood when processing the content. Often, this is a reference to an implementation guide that defines the special rules along with other profiles etc. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [uri](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-uri.json) |
| [Modifier](http://hl7.org/fhir/r4/conformance-rules.html#ismodifier) | True |
| Summary | True |
| Comments | Asserting this rule set restricts the content to be only understood by a limited set of trading partners. This inherently limits the usefulness of the data in the long term. However, the existing health eco-system is highly fractured, and not yet ready to define, collect, and exchange data in a generally computable sense. Wherever possible, implementers and/or specification writers should avoid using this element. Often, when used, the URL is a reference to an implementation guide that defines these special rules as part of it's narrative along with other profiles, value sets, etc. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
 |
| DocumentReference.language |  |
| Short | Language of the resource content |
| Definition | The base language in which the resource is written. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [code](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-code.json) |
| [Binding](http://hl7.org/fhir/r4/terminologies.html) | A human language.[CommonLanguages](https://simplifier.net/resolve?scope=package:hl7.fhir.r5.core@5.0.0&filepath=package/ValueSet-languages.json) ([preferred](http://hl7.org/fhir/r4/terminologies.html#preferred))**Binding extensions**

 |
| Comments | Language is provided to support indexing and accessibility (typically, services such as text to speech use the language tag). The html language tag in the narrative applies to the narrative. The language tag on the resource may be used to specify the language of other presentations generated from the data in the resource. Not all the content has to be in the base language. The Resource.language should not be assumed to apply to the narrative automatically. If a language is specified, it should it also be specified on the div element in the html (see rules in HTML5 for information about the relationship between xml:lang and the html lang attribute). |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
 |
| DocumentReference.text |  |
| Short | Text summary of the resource, for human interpretation |
| Definition | A human-readable narrative that contains a summary of the resource and can be used to represent the content of the resource to a human. The narrative need not encode all the structured data, but is required to contain sufficient detail to make it "clinically safe" for a human to just read the narrative. Resource definitions may define what content should be represented in the narrative to ensure clinical safety. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Narrative](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Narrative.json) |
| Alias | narrative, html, xhtml, display |
| Comments | Contained resources do not have narrative. Resources that are not contained SHOULD have a narrative. In some cases, a resource may only have text with little or no additional discrete data (as long as all minOccurs=1 elements are satisfied). This may be necessary for data from legacy systems where information is captured as a "text blob" or where text is additionally entered raw or narrated and encoded information is added later. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **rim: **N/A
* **rim: **Act.text?
 |
| DocumentReference.contained |  |
| Short | Contained, inline Resources |
| Definition | These resources do not have an independent existence apart from the resource that contains them - they cannot be identified independently, and nor can they have their own independent transaction scope. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Resource](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Resource.json) |
| Alias | inline resources, anonymous resources, contained resources |
| Comments | This should never be done when the content can be identified properly, as once identification is lost, it is extremely difficult (and context dependent) to restore it again. Contained resources may have profiles and tags In their meta elements, but SHALL NOT have security labels. |
| Mappings | * **rim: **Entity. Role, or Act
* **rim: **N/A
 |
| DocumentReference.extension | C |
| Short | Additional content defined by implementations |
| Definition | May be used to represent additional information that is not part of the basic definition of the resource. To make the use of extensions safe and manageable, there is a strict set of governance applied to the definition and use of extensions. Though any implementer can define an extension, there is a set of requirements that SHALL be met as part of the definition of the extension. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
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
| DocumentReference.modifierExtension | ?!C |
| Short | Extensions that cannot be ignored |
| Definition | May be used to represent additional information that is not part of the basic definition of the resource and that modifies the understanding of the element that contains it and/or the understanding of the containing element's descendants. Usually modifier elements provide negation or qualification. To make the use of extensions safe and manageable, there is a strict set of governance applied to the definition and use of extensions. Though any implementer is allowed to define an extension, there is a set of requirements that SHALL be met as part of the definition of the extension. Applications processing a resource are required to check for modifier extensions.Modifier extensions SHALL NOT change the meaning of any elements on Resource or DomainResource (including cannot change the meaning of modifierExtension itself). |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json) |
| [Modifier](http://hl7.org/fhir/r4/conformance-rules.html#ismodifier) | True |
| Alias | extensions, user content |
| Requirements | Modifier extensions allow for extensions that **cannot** be safely ignored to be clearly distinguished from the vast majority of extensions which can be safely ignored. This promotes interoperability by eliminating the need for implementers to prohibit the presence of extensions. For further information, see the [definition of modifier extensions](http://hl7.org/fhir/R4/extensibility.html#modifierExtension). |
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
| DocumentReference.masterIdentifier | Σ |
| Short | Master Version Specific Identifier |
| Definition | Document identifier as assigned by the source of the document. This identifier is specific to this version of the document. This unique identifier may be used elsewhere to identify this version of the document. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Identifier](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Identifier.json) |
| Summary | True |
| Requirements | The structure and format of this Id shall be consistent with the specification corresponding to the formatCode attribute. (e.g. for a DICOM standard document a 64-character numeric UID, for an HL7 CDA format a serialization of the CDA Document Id extension and root in the form "oid^extension", where OID is a 64 digits max, and the Id is a 16 UTF-8 char max. If the OID is coded without the extension then the '^' character shall not be included.). |
| Comments | CDA Document Id extension and root. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **v2: **CX / EI (occasionally, more often EI maps to a resource id or a URL)
* **rim: **II - The Identifier class is a little looser than the v3 type II because it allows URIs as well as registered OIDs or GUIDs. Also maps to Role[classCode=IDENT]
* **servd: **Identifier
* **workflow: **Event.identifier
* **w5: **FiveWs.identifier
* **fhircomposition: **Composition.identifier
* **v2: **TXA-12
* **rim: **.id
* **xds: **DocumentEntry.uniqueId
* **cda: **ClinicalDocument/id
 |
| DocumentReference.identifier | SΣ |
| Short | Other identifiers for the document |
| Definition | Other identifiers associated with the document, including version independent identifiers. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Identifier](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Identifier.json) |
| [Must Support](http://hl7.org/fhir/r4/conformance-rules.html#mustSupport) | True |
| Summary | True |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **v2: **CX / EI (occasionally, more often EI maps to a resource id or a URL)
* **rim: **II - The Identifier class is a little looser than the v3 type II because it allows URIs as well as registered OIDs or GUIDs. Also maps to Role[classCode=IDENT]
* **servd: **Identifier
* **workflow: **Event.identifier
* **w5: **FiveWs.identifier
* **v2: **TXA-16?
* **rim: **.id / .setId
* **xds: **DocumentEntry.entryUUID
 |
| DocumentReference.status | SΣ?! |
| Short | current | superseded | entered-in-error |
| Definition | The status of this document reference. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 1..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [code](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-code.json) |
| [Binding](http://hl7.org/fhir/r4/terminologies.html) | The status of the document reference.[DocumentReferenceStatus](https://simplifier.net/resolve?scope=package:hl7.fhir.r5.core@5.0.0&filepath=package/ValueSet-document-reference-status.json) ([required](http://hl7.org/fhir/r4/terminologies.html#required)) |
| [Must Support](http://hl7.org/fhir/r4/conformance-rules.html#mustSupport) | True |
| [Modifier](http://hl7.org/fhir/r4/conformance-rules.html#ismodifier) | True |
| Summary | True |
| Comments | This is the status of the DocumentReference object, which might be independent from the docStatus element.This element is labeled as a modifier because the status contains the codes that mark the document or reference as not currently valid. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **workflow: **Event.status
* **w5: **FiveWs.status
* **v2: **TXA-19
* **rim: **interim: .completionCode="IN" & ./statusCode[isNormalDatatype()]="active"; final: .completionCode="AU" && ./statusCode[isNormalDatatype()]="complete" and not(./inboundRelationship[typeCode="SUBJ" and isNormalActRelationship()]/source[subsumesCode("ActClass#CACT") and moodCode="EVN" and domainMember("ReviseDocument", code) and isNormalAct()]); amended: .completionCode="AU" && ./statusCode[isNormalDatatype()]="complete" and ./inboundRelationship[typeCode="SUBJ" and isNormalActRelationship()]/source[subsumesCode("ActClass#CACT") and moodCode="EVN" and domainMember("ReviseDocument", code) and isNormalAct() and statusCode="completed"]; withdrawn : .completionCode=NI && ./statusCode[isNormalDatatype()]="obsolete"
* **xds: **DocumentEntry.availabilityStatus
 |
| DocumentReference.docStatus | Σ |
| Short | preliminary | final | amended | entered-in-error |
| Definition | The status of the underlying document. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [code](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-code.json) |
| [Binding](http://hl7.org/fhir/r4/terminologies.html) | Status of the underlying document.[CompositionStatus](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/ValueSet-composition-status.json) ([required](http://hl7.org/fhir/r4/terminologies.html#required)) |
| Summary | True |
| Comments | The document that is pointed to might be in various lifecycle states. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **w5: **FiveWs.status
* **fhircomposition: **Composition.status
* **v2: **TXA-17
* **rim: **.statusCode
 |
| DocumentReference.type | SΣ |
| Short | Kind of document (LOINC if possible) |
| Definition | Specifies the particular kind of document referenced (e.g. History and Physical, Discharge Summary, Progress Note). This usually equates to the purpose of making the document referenced. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 1..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json) |
| [Binding](http://hl7.org/fhir/r4/terminologies.html) | All LOINC values whose SCALE is "Doc" in the LOINC database and the HL7 v3 Code System NullFlavor concept 'unknown'[MentalHealthClinicalNoteTypes](ig-technical_artifacts-artifacts-valueset-mental-health-clinical-note-types.md) ([required](http://hl7.org/fhir/r4/terminologies.html#required))**Binding extensions**

 |
| [Must Support](http://hl7.org/fhir/r4/conformance-rules.html#mustSupport) | True |
| Summary | True |
| Comments | Key metadata element describing the document that describes he exact type of document. Helps humans to assess whether the document is of interest when viewing a list of documents. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **v2: **CE/CNE/CWE
* **rim: **CD
* **orim: **fhir:CodeableConcept rdfs:subClassOf dt:CD
* **workflow: **Event.code
* **w5: **FiveWs.class
* **fhircomposition: **Composition.type
* **v2: **TXA-2
* **rim: **./code
* **xds: **DocumentEntry.type
* **cda: **ClinicalDocument/code/@code The typeCode should be mapped from the ClinicalDocument/code element to a set of document type codes configured in the affinity domain. One suggested coding system to use for typeCode is LOINC, in which case the mapping step can be omitted.
 |
| DocumentReference.category | SΣ |
| Short | Categorization of document |
| Definition | A categorization for the type of document referenced - helps for indexing and searching. This may be implied by or derived from the code specified in the DocumentReference.type. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 1..* |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json) |
| [Binding](http://hl7.org/fhir/r4/terminologies.html) | High-level kind of a clinical document at a macro level.[DocumentClassValueSet](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/ValueSet-document-classcodes.json) ([example](http://hl7.org/fhir/r4/terminologies.html#example)) |
| [Must Support](http://hl7.org/fhir/r4/conformance-rules.html#mustSupport) | True |
| Summary | True |
| Alias | claxs |
| Comments | Key metadata element describing the the category or classification of the document. This is a broader perspective that groups similar documents based on how they would be used. This is a primary key used in searching. |
| [Slicing](http://hl7.org/fhir/r4/profiling.html#slicing) | Unordered, Open, by $this(Pattern) |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **v2: **CE/CNE/CWE
* **rim: **CD
* **orim: **fhir:CodeableConcept rdfs:subClassOf dt:CD
* **w5: **FiveWs.class
* **fhircomposition: **Composition.class
* **rim: **.outboundRelationship[typeCode="COMP].target[classCode="LIST", moodCode="EVN"].code
* **xds: **DocumentEntry.class
* **cda: **Derived from a mapping of /ClinicalDocument/code/@code to an Affinity Domain specified coded value to use and coding system. Affinity Domains are encouraged to use the appropriate value for Type of Service, based on the LOINC Type of Service (see Page 53 of the LOINC User's Manual). Must be consistent with /ClinicalDocument/code/@code
 |
| DocumentReference.category:uscore | Σ |
| Short | 𝗔𝗗𝗗𝗜𝗧𝗜𝗢𝗡𝗔𝗟 𝗨𝗦𝗖𝗗𝗜: Categorization of document |
| Definition | A categorization for the type of document referenced - helps for indexing and searching. This may be implied by or derived from the code specified in the DocumentReference.type. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json) |
| [Binding](http://hl7.org/fhir/r4/terminologies.html) | The US Core DocumentReferences Type Value Set is a "starter set" of categories supported for fetching and storing clinical notes. Note that other codes are permitted, see [Required Bindings When Slicing by Value Sets](general-requirements.html#required-bindings-when-slicing-by-valuesets)[USCoreDocumentReferenceCategory](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/ValueSet-us-core-documentreference-category.json) ([required](http://hl7.org/fhir/r4/terminologies.html#required)) |
| Summary | True |
| Alias | claxs |
| Comments | Key metadata element describing the the category or classification of the document. This is a broader perspective that groups similar documents based on how they would be used. This is a primary key used in searching. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **v2: **CE/CNE/CWE
* **rim: **CD
* **orim: **fhir:CodeableConcept rdfs:subClassOf dt:CD
* **w5: **FiveWs.class
* **fhircomposition: **Composition.class
* **rim: **.outboundRelationship[typeCode="COMP].target[classCode="LIST", moodCode="EVN"].code
* **xds: **DocumentEntry.class
* **cda: **Derived from a mapping of /ClinicalDocument/code/@code to an Affinity Domain specified coded value to use and coding system. Affinity Domains are encouraged to use the appropriate value for Type of Service, based on the LOINC Type of Service (see Page 53 of the LOINC User's Manual). Must be consistent with /ClinicalDocument/code/@code
 |
| DocumentReference.subject | SΣC |
| Short | Who/what is the subject of the document |
| Definition | Who or what the document is about. The document can be about a person, (patient or healthcare practitioner), a device (e.g. a machine) or even a group of subjects (such as a document about a herd of farm animals, or a set of patients that share a common exposure). |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 1..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([Device](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Device.json) | [Group](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Group.json) | [Practitioner](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Practitioner.json) | [USCorePatientProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-patient.json) S ) |
| [Must Support](http://hl7.org/fhir/r4/conformance-rules.html#mustSupport) | True |
| Summary | True |
| Comments | References SHALL be a reference to an actual FHIR resource, and SHALL be resolveable (allowing for access control, temporary unavailability, etc.). Resolution can be either by retrieval from the URL, or, where applicable by resource type, by treating an absolute reference as a canonical URL and looking it up in a local registry/repository. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ref-1: **SHALL have a contained resource if a local reference is provided
`reference.exists() implies (reference.startsWith('#').not() or (reference.substring(1).trace('url') in %rootResource.contained.id.trace('ids')) or (reference='#' and %rootResource!=%resource))`
 |
| Mappings | * **rim: **n/a
* **rim: **The target of a resource reference is a RIM entry point (Act, Role, or Entity)
* **workflow: **Event.subject
* **w5: **FiveWs.subject[x]
* **fhircomposition: **Composition.subject
* **v2: **PID-3 (No standard way to define a Practitioner or Group subject in HL7 v2 MDM message)
* **rim: **.participation[typeCode="SBJ"].role[typeCode="PAT"]
* **xds: **DocumentEntry.patientId
* **cda: **ClinicalDocument/recordTarget/
* **w5: **FiveWs.subject
 |
| DocumentReference.date | SΣ |
| Short | When this document reference was created |
| Definition | When the document reference was created. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [instant](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-instant.json) |
| [Must Support](http://hl7.org/fhir/r4/conformance-rules.html#mustSupport) | True |
| Summary | True |
| Alias | indexed |
| Comments | Referencing/indexing time is used for tracking, organizing versions and searching. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **workflow: **Event.occurrence[x]
* **w5: **FiveWs.recorded
* **fhircomposition: **Composition.date
* **rim: **.availabilityTime[type="TS"]
 |
| DocumentReference.author | SΣC |
| Short | Who and/or what authored the document |
| Definition | Identifies who is responsible for adding the information to the document. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([Device](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Device.json) | [USCoreOrganizationProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-organization.json) | [USCorePatientProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-patient.json) | [USCorePractitionerProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-practitioner.json) S  | [USCorePractitionerRoleProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-practitionerrole.json) | [USCoreRelatedPersonProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-relatedperson.json)) |
| [Must Support](http://hl7.org/fhir/r4/conformance-rules.html#mustSupport) | True |
| Summary | True |
| Comments | Not necessarily who did the actual data entry (i.e. typist) or who was the source (informant). |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ref-1: **SHALL have a contained resource if a local reference is provided
`reference.exists() implies (reference.startsWith('#').not() or (reference.substring(1).trace('url') in %rootResource.contained.id.trace('ids')) or (reference='#' and %rootResource!=%resource))`
 |
| Mappings | * **rim: **n/a
* **rim: **The target of a resource reference is a RIM entry point (Act, Role, or Entity)
* **workflow: **Event.performer.actor
* **fhircomposition: **Composition.author
* **v2: **TXA-9 (No standard way to indicate a Device in HL7 v2 MDM message)
* **rim: **.participation[typeCode="AUT"].role[classCode="ASSIGNED"]
* **xds: **DocumentEntry.author
* **cda: **ClinicalDocument/author
 |
| DocumentReference.authenticator | C |
| Short | Who/what authenticated the document |
| Definition | Which person or organization authenticates that this document is valid. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([Organization](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Organization.json) | [Practitioner](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Practitioner.json) | [PractitionerRole](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-PractitionerRole.json)) |
| Comments | Represents a participant within the author institution who has legally authenticated or attested the document. Legal authentication implies that a document has been signed manually or electronically by the legal Authenticator. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ref-1: **SHALL have a contained resource if a local reference is provided
`reference.exists() implies (reference.startsWith('#').not() or (reference.substring(1).trace('url') in %rootResource.contained.id.trace('ids')) or (reference='#' and %rootResource!=%resource))`
 |
| Mappings | * **rim: **n/a
* **rim: **The target of a resource reference is a RIM entry point (Act, Role, or Entity)
* **workflow: **Event.performer.actor
* **w5: **FiveWs.witness
* **fhircomposition: **Composition.attester
* **v2: **TXA-10
* **rim: **.participation[typeCode="AUTHEN"].role[classCode="ASSIGNED"]
* **xds: **DocumentEntry.legalAuthenticator
* **cda: **ClinicalDocument/legalAuthenticator
 |
| DocumentReference.custodian | C |
| Short | Organization which maintains the document |
| Definition | Identifies the organization or group who is responsible for ongoing maintenance of and access to the document. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([Organization](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Organization.json)) |
| Comments | Identifies the logical organization (software system, vendor, or department) to go to find the current version, where to report issues, etc. This is different from the physical location (URL, disk drive, or server) of the document, which is the technical location of the document, which host may be delegated to the management of some other organization. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ref-1: **SHALL have a contained resource if a local reference is provided
`reference.exists() implies (reference.startsWith('#').not() or (reference.substring(1).trace('url') in %rootResource.contained.id.trace('ids')) or (reference='#' and %rootResource!=%resource))`
 |
| Mappings | * **rim: **n/a
* **rim: **The target of a resource reference is a RIM entry point (Act, Role, or Entity)
* **workflow: **Event.performer.actor
* **fhircomposition: **Composition.custodian
* **rim: **.participation[typeCode="RCV"].role[classCode="CUST"].scoper[classCode="ORG" and determinerCode="INST"]
 |
| DocumentReference.relatesTo | Σ |
| Short | Relationships to other documents |
| Definition | Relationships that this document has with other document references that already exist. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [BackboneElement](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-BackboneElement.json) |
| Summary | True |
| Comments | This element is labeled as a modifier because documents that append to other documents are incomplete on their own. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **fhircomposition: **Composition.relatesTo
* **rim: **.outboundRelationship
* **xds: **DocumentEntry Associations
 |
| DocumentReference.relatesTo.id |  |
| Short | Unique id for inter-element referencing |
| Definition | Unique id for the element within a resource (for internal references). This may be any string value that does not contain spaces. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json) |
| Mappings | * **rim: **n/a
 |
| DocumentReference.relatesTo.extension | C |
| Short | Additional content defined by implementations |
| Definition | May be used to represent additional information that is not part of the basic definition of the element. To make the use of extensions safe and manageable, there is a strict set of governance applied to the definition and use of extensions. Though any implementer can define an extension, there is a set of requirements that SHALL be met as part of the definition of the extension. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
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
| DocumentReference.relatesTo.modifierExtension | Σ?!C |
| Short | Extensions that cannot be ignored even if unrecognized |
| Definition | May be used to represent additional information that is not part of the basic definition of the element and that modifies the understanding of the element in which it is contained and/or the understanding of the containing element's descendants. Usually modifier elements provide negation or qualification. To make the use of extensions safe and manageable, there is a strict set of governance applied to the definition and use of extensions. Though any implementer can define an extension, there is a set of requirements that SHALL be met as part of the definition of the extension. Applications processing a resource are required to check for modifier extensions.Modifier extensions SHALL NOT change the meaning of any elements on Resource or DomainResource (including cannot change the meaning of modifierExtension itself). |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json) |
| [Modifier](http://hl7.org/fhir/r4/conformance-rules.html#ismodifier) | True |
| Summary | True |
| Alias | extensions, user content, modifiers |
| Requirements | Modifier extensions allow for extensions that **cannot** be safely ignored to be clearly distinguished from the vast majority of extensions which can be safely ignored. This promotes interoperability by eliminating the need for implementers to prohibit the presence of extensions. For further information, see the [definition of modifier extensions](http://hl7.org/fhir/R4/extensibility.html#modifierExtension). |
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
| DocumentReference.relatesTo.code | Σ |
| Short | replaces | transforms | signs | appends |
| Definition | The type of relationship that this document has with anther document. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 1..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [code](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-code.json) |
| [Binding](http://hl7.org/fhir/r4/terminologies.html) | The type of relationship between documents.[DocumentRelationshipType](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/ValueSet-document-relationship-type.json) ([required](http://hl7.org/fhir/r4/terminologies.html#required)) |
| Summary | True |
| Comments | If this document appends another document, then the document cannot be fully understood without also accessing the referenced document. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **fhircomposition: **Composition.relatesTo.code
* **rim: **.outboundRelationship.typeCode
* **xds: **DocumentEntry Associations type
 |
| DocumentReference.relatesTo.target | ΣC |
| Short | Target of the relationship |
| Definition | The target document of this relationship. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 1..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([DocumentReference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-DocumentReference.json)) |
| Summary | True |
| Comments | References SHALL be a reference to an actual FHIR resource, and SHALL be resolveable (allowing for access control, temporary unavailability, etc.). Resolution can be either by retrieval from the URL, or, where applicable by resource type, by treating an absolute reference as a canonical URL and looking it up in a local registry/repository. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ref-1: **SHALL have a contained resource if a local reference is provided
`reference.exists() implies (reference.startsWith('#').not() or (reference.substring(1).trace('url') in %rootResource.contained.id.trace('ids')) or (reference='#' and %rootResource!=%resource))`
 |
| Mappings | * **rim: **n/a
* **rim: **The target of a resource reference is a RIM entry point (Act, Role, or Entity)
* **fhircomposition: **Composition.relatesTo.target
* **rim: **.target[classCode="DOC", moodCode="EVN"].id
* **xds: **DocumentEntry Associations reference
 |
| DocumentReference.description | Σ |
| Short | Human-readable description |
| Definition | Human-readable description of the source document. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json) |
| Summary | True |
| Requirements | Helps humans to assess whether the document is of interest. |
| Comments | What the document is about, a terse summary of the document. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **v2: **TXA-25
* **rim: **.outboundRelationship[typeCode="SUBJ"].target.text
* **xds: **DocumentEntry.comments
 |
| DocumentReference.securityLabel | Σ |
| Short | Document security-tags |
| Definition | A set of Security-Tag codes specifying the level of privacy/security of the Document. Note that DocumentReference.meta.security contains the security labels of the "reference" to the document, while DocumentReference.securityLabel contains a snapshot of the security labels on the document the reference refers to. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json) |
| [Binding](http://hl7.org/fhir/r4/terminologies.html) | Security Labels from the Healthcare Privacy and Security Classification System.[AllSecurityLabels](https://simplifier.net/resolve?scope=package:hl7.fhir.r5.core@5.0.0&filepath=package/ValueSet-security-labels.json) ([extensible](http://hl7.org/fhir/r4/terminologies.html#extensible)) |
| Summary | True |
| Requirements | Use of the Health Care Privacy/Security Classification (HCS) system of security-tag use is recommended. |
| Comments | The confidentiality codes can carry multiple vocabulary items. HL7 has developed an understanding of security and privacy tags that might be desirable in a Document Sharing environment, called HL7 Healthcare Privacy and Security Classification System (HCS). The following specification is recommended but not mandated, as the vocabulary bindings are an administrative domain responsibility. The use of this method is up to the policy domain such as the XDS Affinity Domain or other Trust Domain where all parties including sender and recipients are trusted to appropriately tag and enforce.In the HL7 Healthcare Privacy and Security Classification (HCS) there are code systems specific to Confidentiality, Sensitivity, Integrity, and Handling Caveats. Some values would come from a local vocabulary as they are related to workflow roles and special projects. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **v2: **CE/CNE/CWE
* **rim: **CD
* **orim: **fhir:CodeableConcept rdfs:subClassOf dt:CD
* **fhircomposition: **Composition.confidentiality, Composition.meta.security
* **v2: **TXA-18
* **rim: **.confidentialityCode
* **xds: **DocumentEntry.confidentialityCode
* **cda: **ClinicalDocument/confidentialityCode/@code
 |
| DocumentReference.content | SΣ |
| Short | Document referenced |
| Definition | The document and format referenced. There may be multiple content element repetitions, each with a different format. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 1..* |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [BackboneElement](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-BackboneElement.json) |
| [Must Support](http://hl7.org/fhir/r4/conformance-rules.html#mustSupport) | True |
| Summary | True |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **fhircomposition: **Bundle(Composition+*)
* **rim: **document.text
 |
| DocumentReference.content.id |  |
| Short | Unique id for inter-element referencing |
| Definition | Unique id for the element within a resource (for internal references). This may be any string value that does not contain spaces. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json) |
| Mappings | * **rim: **n/a
 |
| DocumentReference.content.extension | C |
| Short | Additional content defined by implementations |
| Definition | May be used to represent additional information that is not part of the basic definition of the element. To make the use of extensions safe and manageable, there is a strict set of governance applied to the definition and use of extensions. Though any implementer can define an extension, there is a set of requirements that SHALL be met as part of the definition of the extension. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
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
| DocumentReference.content.modifierExtension | Σ?!C |
| Short | Extensions that cannot be ignored even if unrecognized |
| Definition | May be used to represent additional information that is not part of the basic definition of the element and that modifies the understanding of the element in which it is contained and/or the understanding of the containing element's descendants. Usually modifier elements provide negation or qualification. To make the use of extensions safe and manageable, there is a strict set of governance applied to the definition and use of extensions. Though any implementer can define an extension, there is a set of requirements that SHALL be met as part of the definition of the extension. Applications processing a resource are required to check for modifier extensions.Modifier extensions SHALL NOT change the meaning of any elements on Resource or DomainResource (including cannot change the meaning of modifierExtension itself). |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json) |
| [Modifier](http://hl7.org/fhir/r4/conformance-rules.html#ismodifier) | True |
| Summary | True |
| Alias | extensions, user content, modifiers |
| Requirements | Modifier extensions allow for extensions that **cannot** be safely ignored to be clearly distinguished from the vast majority of extensions which can be safely ignored. This promotes interoperability by eliminating the need for implementers to prohibit the presence of extensions. For further information, see the [definition of modifier extensions](http://hl7.org/fhir/R4/extensibility.html#modifierExtension). |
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
| DocumentReference.content.attachment | SΣC |
| Short | Where to access the document |
| Definition | The document and format referenced. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 1..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Attachment](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Attachment.json) |
| [Must Support](http://hl7.org/fhir/r4/conformance-rules.html#mustSupport) | True |
| Summary | True |
| Comments | If there are multiple `DocumentReference.content` element repetitions, these **SHALL** all represent the same document in different format or attachment metadata. The content element **SHALL NOT** contain different versions of the same content. For version handling use multiple DocumentReferences with `DocumentReference.relatesTo`. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **att-1: **If the Attachment has data, it SHALL have a contentType
`data.empty() or contentType.exists()`
* **us-core-6: **DocumentReference.content.attachment.url or DocumentReference.content.attachment.data or both SHALL be present.
`url.exists() or data.exists()`
 |
| Mappings | * **rim: **n/a
* **v2: **ED/RP
* **rim: **ED
* **fhircomposition: **Composition.language, Composition.title, Composition.date
* **v2: **TXA-3 for mime type
* **rim: **document.text
* **xds: **DocumentEntry.mimeType, DocumentEntry.languageCode, DocumentEntry.URI, DocumentEntry.size, DocumentEntry.hash, DocumentEntry.title, DocumentEntry.creationTime
* **cda: **ClinicalDocument/languageCode, ClinicalDocument/title, ClinicalDocument/date
 |
| DocumentReference.content.attachment.id |  |
| Short | Unique id for inter-element referencing |
| Definition | Unique id for the element within a resource (for internal references). This may be any string value that does not contain spaces. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json) |
| Mappings | * **rim: **n/a
 |
| DocumentReference.content.attachment.extension | C |
| Short | Additional content defined by implementations |
| Definition | May be used to represent additional information that is not part of the basic definition of the element. To make the use of extensions safe and manageable, there is a strict set of governance applied to the definition and use of extensions. Though any implementer can define an extension, there is a set of requirements that SHALL be met as part of the definition of the extension. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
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
| DocumentReference.content.attachment.contentType | SΣ |
| Short | Mime type of the content, with charset etc. |
| Definition | Identifies the type of the data in the attachment and allows a method to be chosen to interpret or render the data. Includes mime type parameters such as charset where appropriate. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [code](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-code.json) |
| [Binding](http://hl7.org/fhir/r4/terminologies.html) | The mime type of an attachment. Any valid mime type is allowed.[Mime Types](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/ValueSet-mimetypes.json) ([required](http://hl7.org/fhir/r4/terminologies.html#required)) |
| [Must Support](http://hl7.org/fhir/r4/conformance-rules.html#mustSupport) | True |
| Summary | True |
| Requirements | Processors of the data need to be able to know how to interpret the data. |
| Comments | Note that FHIR strings SHALL NOT exceed 1MB in size |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Examples | General```text/plain; charset=UTF-8, image/png``` |
| Mappings | * **rim: **n/a
* **v2: **ED.2+ED.3/RP.2+RP.3. Note conversion may be needed if old style values are being used
* **rim: **./mediaType, ./charset
 |
| DocumentReference.content.attachment.language | Σ |
| Short | Human language of the content (BCP-47) |
| Definition | The human language of the content. The value can be any valid value according to BCP 47. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [code](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-code.json) |
| [Binding](http://hl7.org/fhir/r4/terminologies.html) | A human language.[CommonLanguages](https://simplifier.net/resolve?scope=package:hl7.fhir.r5.core@5.0.0&filepath=package/ValueSet-languages.json) ([preferred](http://hl7.org/fhir/r4/terminologies.html#preferred))**Binding extensions**

 |
| Summary | True |
| Requirements | Users need to be able to choose between the languages in a set of attachments. |
| Comments | Note that FHIR strings SHALL NOT exceed 1MB in size |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Examples | General```en-AU``` |
| Mappings | * **rim: **n/a
* **rim: **./language
 |
| DocumentReference.content.attachment.data | SC |
| Short | Data inline, base64ed |
| Definition | The actual data of the attachment - a sequence of bytes, base64 encoded. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [base64Binary](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-base64Binary.json) |
| [Must Support](http://hl7.org/fhir/r4/conformance-rules.html#mustSupport) | True |
| Requirements | The data needs to able to be transmitted inline. |
| Comments | The base64-encoded data SHALL be expressed in the same character set as the base resource XML or JSON. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1**, **us-core-6** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **v2: **ED.5
* **rim: **./data
 |
| DocumentReference.content.attachment.url | SΣC |
| Short | Uri where the data can be found |
| Definition | A location where the data can be accessed. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [url](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-url.json) |
| [Must Support](http://hl7.org/fhir/r4/conformance-rules.html#mustSupport) | True |
| Summary | True |
| Requirements | The data needs to be transmitted by reference. |
| Comments | If both data and url are provided, the url SHALL point to the same content as the data contains. Urls may be relative references or may reference transient locations such as a wrapping envelope using cid: though this has ramifications for using signatures. Relative URLs are interpreted relative to the service url, like a resource reference, rather than relative to the resource itself. If a URL is provided, it SHALL resolve to actual data. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1**, **us-core-6** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Examples | General```http://www.acme.com/logo-small.png``` |
| Mappings | * **rim: **n/a
* **v2: **RP.1+RP.2 - if they refer to a URL (see v2.6)
* **rim: **./reference/literal
 |
| DocumentReference.content.attachment.size | Σ |
| Short | Number of bytes of content (if url provided) |
| Definition | The number of bytes of data that make up this attachment (before base64 encoding, if that is done). |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [unsignedInt](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-unsignedInt.json) |
| Summary | True |
| Requirements | Representing the size allows applications to determine whether they should fetch the content automatically in advance, or refuse to fetch it at all. |
| Comments | The number of bytes is redundant if the data is provided as a base64binary, but is useful if the data is provided as a url reference. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **rim: **N/A (needs data type R3 proposal)
 |
| DocumentReference.content.attachment.hash | Σ |
| Short | Hash of the data (sha-1, base64ed) |
| Definition | The calculated hash of the data using SHA-1. Represented using base64. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [base64Binary](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-base64Binary.json) |
| Summary | True |
| Requirements | Included so that applications can verify that the contents of a location have not changed due to technical failures (e.g., storage rot, transport glitch, incorrect version). |
| Comments | The hash is calculated on the data prior to base64 encoding, if the data is based64 encoded. The hash is not intended to support digital signatures. Where protection against malicious threats a digital signature should be considered, see [Provenance.signature](http://hl7.org/fhir/R4/provenance-definitions.html#Provenance.signature) for mechanism to protect a resource with a digital signature. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **rim: **.integrityCheck[parent::ED/integrityCheckAlgorithm="SHA-1"]
 |
| DocumentReference.content.attachment.title | Σ |
| Short | Label to display in place of the data |
| Definition | A label or set of text to display in place of the data. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json) |
| Summary | True |
| Requirements | Applications need a label to display to a human user in place of the actual data if the data cannot be rendered or perceived by the viewer. |
| Comments | Note that FHIR strings SHALL NOT exceed 1MB in size |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Examples | General```Official Corporate Logo``` |
| Mappings | * **rim: **n/a
* **rim: **./title/data
 |
| DocumentReference.content.attachment.creation | Σ |
| Short | Date attachment was first created |
| Definition | The date that the attachment was first created. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [dateTime](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-dateTime.json) |
| Summary | True |
| Requirements | This is often tracked as an integrity issue for use of the attachment. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **rim: **N/A (needs data type R3 proposal)
 |
| DocumentReference.content.format | SΣ |
| Short | Format/content rules for the document |
| Definition | An identifier of the document encoding, structure, and template that the document conforms to beyond the base format indicated in the mimeType. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Coding](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Coding.json) |
| [Binding](http://hl7.org/fhir/r4/terminologies.html) | Document Format Codes.[HL7FormatCodes](https://simplifier.net/resolve?scope=package:hl7.terminology.r4@6.2.0&filepath=package/ValueSet-v3-HL7FormatCodes.json) ([extensible](http://hl7.org/fhir/r4/terminologies.html#extensible)) |
| [Must Support](http://hl7.org/fhir/r4/conformance-rules.html#mustSupport) | True |
| Summary | True |
| Comments | Note that while IHE mostly issues URNs for format types, not all documents can be identified by a URI. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **v2: **CE/CNE/CWE subset one of the sets of component 1-3 or 4-6
* **rim: **CV
* **orim: **fhir:Coding rdfs:subClassOf dt:CDCoding
* **fhircomposition: **Composition.meta.profile
* **rim: **document.text
* **xds: **DocumentEntry.formatCode
* **cda: **derived from the IHE Profile or Implementation Guide templateID
 |
| DocumentReference.context | SΣ |
| Short | Clinical context of document |
| Definition | The clinical context in which the document was prepared. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [BackboneElement](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-BackboneElement.json) |
| [Must Support](http://hl7.org/fhir/r4/conformance-rules.html#mustSupport) | True |
| Summary | True |
| Comments | These values are primarily added to help with searching for interesting/relevant documents. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **rim: **outboundRelationship[typeCode="SUBJ"].target[classCode<'ACT']
 |
| DocumentReference.context.id |  |
| Short | Unique id for inter-element referencing |
| Definition | Unique id for the element within a resource (for internal references). This may be any string value that does not contain spaces. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [string](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-string.json) |
| Mappings | * **rim: **n/a
 |
| DocumentReference.context.extension | C |
| Short | Additional content defined by implementations |
| Definition | May be used to represent additional information that is not part of the basic definition of the element. To make the use of extensions safe and manageable, there is a strict set of governance applied to the definition and use of extensions. Though any implementer can define an extension, there is a set of requirements that SHALL be met as part of the definition of the extension. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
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
| DocumentReference.context.modifierExtension | Σ?!C |
| Short | Extensions that cannot be ignored even if unrecognized |
| Definition | May be used to represent additional information that is not part of the basic definition of the element and that modifies the understanding of the element in which it is contained and/or the understanding of the containing element's descendants. Usually modifier elements provide negation or qualification. To make the use of extensions safe and manageable, there is a strict set of governance applied to the definition and use of extensions. Though any implementer can define an extension, there is a set of requirements that SHALL be met as part of the definition of the extension. Applications processing a resource are required to check for modifier extensions.Modifier extensions SHALL NOT change the meaning of any elements on Resource or DomainResource (including cannot change the meaning of modifierExtension itself). |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Extension](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Extension.json) |
| [Modifier](http://hl7.org/fhir/r4/conformance-rules.html#ismodifier) | True |
| Summary | True |
| Alias | extensions, user content, modifiers |
| Requirements | Modifier extensions allow for extensions that **cannot** be safely ignored to be clearly distinguished from the vast majority of extensions which can be safely ignored. This promotes interoperability by eliminating the need for implementers to prohibit the presence of extensions. For further information, see the [definition of modifier extensions](http://hl7.org/fhir/R4/extensibility.html#modifierExtension). |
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
| DocumentReference.context.encounter | SC |
| Short | Context of the document content |
| Definition | Describes the clinical encounter or type of care that the document content is associated with. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([USCoreEncounterProfile](https://simplifier.net/resolve?scope=package:hl7.fhir.us.core@7.0.0&filepath=package/StructureDefinition-us-core-encounter.json)) |
| [Must Support](http://hl7.org/fhir/r4/conformance-rules.html#mustSupport) | True |
| Comments | References SHALL be a reference to an actual FHIR resource, and SHALL be resolveable (allowing for access control, temporary unavailability, etc.). Resolution can be either by retrieval from the URL, or, where applicable by resource type, by treating an absolute reference as a canonical URL and looking it up in a local registry/repository. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ref-1: **SHALL have a contained resource if a local reference is provided
`reference.exists() implies (reference.startsWith('#').not() or (reference.substring(1).trace('url') in %rootResource.contained.id.trace('ids')) or (reference='#' and %rootResource!=%resource))`
 |
| Mappings | * **rim: **n/a
* **rim: **The target of a resource reference is a RIM entry point (Act, Role, or Entity)
* **workflow: **Event.context
* **w5: **FiveWs.context
* **fhircomposition: **Composition.encounter
* **rim: **unique(highest(./outboundRelationship[typeCode="SUBJ" and isNormalActRelationship()], priorityNumber)/target[moodCode="EVN" and classCode=("ENC", "PCPR") and isNormalAct])
 |
| DocumentReference.context.event |  |
| Short | Main clinical acts documented |
| Definition | This list of codes represents the main clinical acts, such as a colonoscopy or an appendectomy, being documented. In some cases, the event is inherent in the type Code, such as a "History and Physical Report" in which the procedure being documented is necessarily a "History and Physical" act. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json) |
| [Binding](http://hl7.org/fhir/r4/terminologies.html) | This list of codes represents the main clinical acts being documented.[ActCode](https://simplifier.net/resolve?scope=package:hl7.terminology.r4@6.2.0&filepath=package/ValueSet-v3-ActCode.json) ([example](http://hl7.org/fhir/r4/terminologies.html#example)) |
| Comments | An event can further specialize the act inherent in the type, such as where it is simply "Procedure Report" and the procedure was a "colonoscopy". If one or more event codes are included, they shall not conflict with the values inherent in the class or type elements as such a conflict would create an ambiguous situation. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **v2: **CE/CNE/CWE
* **rim: **CD
* **orim: **fhir:CodeableConcept rdfs:subClassOf dt:CD
* **fhircomposition: **Composition.event.code
* **rim: **.code
* **xds: **DocumentEntry.eventCodeList
 |
| DocumentReference.context.period | SΣC |
| Short | Time of service that is being documented |
| Definition | The time period over which the service that is described by the document was provided. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Period](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Period.json) |
| [Must Support](http://hl7.org/fhir/r4/conformance-rules.html#mustSupport) | True |
| Summary | True |
| Comments | A Period specifies a range of time; the context of use will specify whether the entire range applies (e.g. "the patient was an inpatient of the hospital for this time range") or one value from the range applies (e.g. "give to the patient between these two times").Period is not used for a duration (a measure of elapsed time). See [Duration](http://hl7.org/fhir/R4/datatypes.html#Duration). |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **per-1: **If present, start SHALL have a lower value than end
`start.hasValue().not() or end.hasValue().not() or (start <= end)`
 |
| Mappings | * **rim: **n/a
* **v2: **DR
* **rim: **IVL<TS>[lowClosed="true" and highClosed="true"] or URG<TS>[lowClosed="true" and highClosed="true"]
* **fhircomposition: **Composition.event.period
* **rim: **.effectiveTime
* **xds: **DocumentEntry.serviceStartTime, DocumentEntry.serviceStopTime
* **cda: **ClinicalDocument/documentationOf/ serviceEvent/effectiveTime/low/ @value --> ClinicalDocument/documentationOf/ serviceEvent/effectiveTime/high/ @value
 |
| DocumentReference.context.facilityType |  |
| Short | Kind of facility where patient was seen |
| Definition | The kind of facility where the patient was seen. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json) |
| [Binding](http://hl7.org/fhir/r4/terminologies.html) | XDS Facility Type.[FacilityTypeCodeValueSet](https://simplifier.net/resolve?scope=package:hl7.fhir.r5.core@5.0.0&filepath=package/ValueSet-c80-facilitycodes.json) ([example](http://hl7.org/fhir/r4/terminologies.html#example)) |
| Comments | Not all terminology uses fit this general pattern. In some cases, models should not use CodeableConcept and use Coding directly and provide their own structure for managing text, codings, translations and the relationship between elements and pre- and post-coordination. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **v2: **CE/CNE/CWE
* **rim: **CD
* **orim: **fhir:CodeableConcept rdfs:subClassOf dt:CD
* **fhircomposition: **usually from a mapping to a local ValueSet
* **rim: **.participation[typeCode="LOC"].role[classCode="DSDLOC"].code
* **xds: **DocumentEntry.healthcareFacilityTypeCode
* **cda: **usually a mapping to a local ValueSet. Must be consistent with /clinicalDocument/code
 |
| DocumentReference.context.practiceSetting |  |
| Short | Additional details about where the content was created (e.g. clinical specialty) |
| Definition | This property may convey specifics about the practice setting where the content was created, often reflecting the clinical specialty. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [CodeableConcept](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-CodeableConcept.json) |
| [Binding](http://hl7.org/fhir/r4/terminologies.html) | Additional details about where the content was created (e.g. clinical specialty).[PracticeSettingCodeValueSet](https://simplifier.net/resolve?scope=package:hl7.fhir.r5.core@5.0.0&filepath=package/ValueSet-c80-practice-codes.json) ([example](http://hl7.org/fhir/r4/terminologies.html#example)) |
| Requirements | This is an important piece of metadata that providers often rely upon to quickly sort and/or filter out to find specific content. |
| Comments | This element should be based on a coarse classification system for the class of specialty practice. Recommend the use of the classification system for Practice Setting, such as that described by the Subject Matter Domain in LOINC. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
 |
| Mappings | * **rim: **n/a
* **v2: **CE/CNE/CWE
* **rim: **CD
* **orim: **fhir:CodeableConcept rdfs:subClassOf dt:CD
* **fhircomposition: **usually from a mapping to a local ValueSet
* **rim: **.participation[typeCode="LOC"].role[classCode="DSDLOC"].code
* **xds: **DocumentEntry.practiceSettingCode
* **cda: **usually from a mapping to a local ValueSet
 |
| DocumentReference.context.sourcePatientInfo | C |
| Short | Patient demographics from source |
| Definition | The Patient Information as known when the document was published. May be a reference to a version specific, or contained. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..1 |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([Patient](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Patient.json)) |
| Comments | References SHALL be a reference to an actual FHIR resource, and SHALL be resolveable (allowing for access control, temporary unavailability, etc.). Resolution can be either by retrieval from the URL, or, where applicable by resource type, by treating an absolute reference as a canonical URL and looking it up in a local registry/repository. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ref-1: **SHALL have a contained resource if a local reference is provided
`reference.exists() implies (reference.startsWith('#').not() or (reference.substring(1).trace('url') in %rootResource.contained.id.trace('ids')) or (reference='#' and %rootResource!=%resource))`
 |
| Mappings | * **rim: **n/a
* **rim: **The target of a resource reference is a RIM entry point (Act, Role, or Entity)
* **fhircomposition: **Composition.subject
* **rim: **.participation[typeCode="SBJ"].role[typeCode="PAT"]
* **xds: **DocumentEntry.sourcePatientInfo, DocumentEntry.sourcePatientId
* **cda: **ClinicalDocument/recordTarget/
 |
| DocumentReference.context.related | C |
| Short | Related identifiers or resources |
| Definition | Related identifiers or resources associated with the DocumentReference. |
| [Cardinality](http://hl7.org/fhir/r4/conformance-rules.html#cardinality) | 0..* |
| [Type](http://hl7.org/fhir/r4/datatypes.html) | [Reference](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Reference.json)([Resource](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-Resource.json)) |
| Comments | May be identifiers or resources that caused the DocumentReference or referenced Document to be created. |
| Conditions | The cardinality or value of this element may be affected by these constraints: **ele-1** |
| Constraints | * **ele-1: **All FHIR elements must have a @value or children
`hasValue() or (children().count() > id.count())`
* **ref-1: **SHALL have a contained resource if a local reference is provided
`reference.exists() implies (reference.startsWith('#').not() or (reference.substring(1).trace('url') in %rootResource.contained.id.trace('ids')) or (reference='#' and %rootResource!=%resource))`
 |
| Mappings | * **rim: **n/a
* **rim: **The target of a resource reference is a RIM entry point (Act, Role, or Entity)
* **fhircomposition: **Composition.event.detail
* **rim: **./outboundRelationship[typeCode="PERT" and isNormalActRelationship()] / target[isNormalAct]
* **xds: **DocumentEntry.referenceIdList
* **cda: **ClinicalDocument/relatedDocument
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
mental-health-clinical-notes
"
 />

<
[url](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.url)
value
=
"
http://fhir.org/guides/onc/bhp/StructureDefinition/mental-health-clinical-notes
"
 />

<
[version](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.version)
value
=
"
0.2.0
"
 />

<
[name](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.name)
value
=
"
MentalHealthClinicalNotes
"
 />

<
[title](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.title)
value
=
"
Mental Health Clinical Notes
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
[experimental](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.experimental)
value
=
"
true
"
 />

<
[description](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.description)
value
=
"
This profile on US Core DocumentReference constrains type to be of five allowable mental health clinical note types via binding to Mental Health Clinical Notes (ValueSet)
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
resource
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
[type](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.type)
value
=
"
DocumentReference
"
 />

<
[baseDefinition](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.baseDefinition)
value
=
"
http://hl7.org/fhir/us/core/StructureDefinition/us-core-documentreference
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
DocumentReference.type
"
>

<
[path](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.path)
value
=
"
DocumentReference.type
"
 />

<
[binding](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.binding)
>

<
[strength](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.binding.strength)
value
=
"
required
"
 />

<
[valueSet](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.binding.valueSet)
value
=
"
http://fhir.org/guides/onc/bhp/ValueSet/mental-health-clinical-note-types
"
 />

</
binding
>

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
mental-health-clinical-notes
"
,

"
[url](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.url)
"
: 
"
http://fhir.org/guides/onc/bhp/StructureDefinition/mental-health-clinical-notes
"
,

"
[version](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.version)
"
: 
"
0.2.0
"
,

"
[name](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.name)
"
: 
"
MentalHealthClinicalNotes
"
,

"
[title](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.title)
"
: 
"
Mental Health Clinical Notes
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
[experimental](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.experimental)
"
: 
true
,

"
[description](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.description)
"
: 
"
This profile on US Core DocumentReference constrains type to be of five allowable mental health clinical note types via binding to Mental Health Clinical Notes (ValueSet)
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
resource
"
,

"
[abstract](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.abstract)
"
: 
false
,

"
[type](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.type)
"
: 
"
DocumentReference
"
,

"
[baseDefinition](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.baseDefinition)
"
: 
"
http://hl7.org/fhir/us/core/StructureDefinition/us-core-documentreference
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
DocumentReference.type
"
,

"
[path](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.path)
"
: 
"
DocumentReference.type
"
,

"
[binding](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.binding)
"
: 
{

"
[strength](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.binding.strength)
"
: 
"
required
"
,

"
[valueSet](https://simplifier.net/resolve?scope=package:hl7.fhir.r4.examples@4.0.1&filepath=package/StructureDefinition-StructureDefinition.json&tab=details#StructureDefinition.differential.element.binding.valueSet)
"
: 
"
http://fhir.org/guides/onc/bhp/ValueSet/mental-health-clinical-note-types
"

}

}

]

}

}

| | |
| :--- | :--- |
| mental-health-consult-note-example-1 | [DocumentReference/mental-health-consult-note-example-1](ig-technical_artifacts-artifacts-example-mental-health-consult-note-example-1.md) |
| mental-health-discharge-summary-example-1 | [DocumentReference/mental-health-discharge-summary-example-1](ig-technical_artifacts-artifacts-example-mental-health-discharge-summary-example-1.md) |
| mental-health-hx-physical-example-1 | [DocumentReference/mental-health-hx-physical-example-1](ig-technical_artifacts-artifacts-example-mental-health-hx-physical-example-1.md) |
| mental-health-procedure-example-1 | [DocumentReference/mental-health-procedure-example-1](ig-technical_artifacts-artifacts-example-mental-health-procedure-example-1.md) |
| mental-health-progress-example-1 | [DocumentReference/mental-health-progress-example-1](ig-technical_artifacts-artifacts-example-mental-health-progress-example-1.md) |

### Terminology Bindings

| | | |
| :--- | :--- | :--- |
| DocumentReference.type | required | [http://fhir.org/guides/onc/bhp/ValueSet/mental-health-clinical-note-types](ig-technical_artifacts-artifacts-valueset-mental-health-clinical-note-types.md) |

### Constraints

