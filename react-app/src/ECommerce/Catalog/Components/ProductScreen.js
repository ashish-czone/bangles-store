import React, { Component } from 'react';
import { Container, H2, Picker } from 'native-base';
import { fetchProductDetail, fetchAttributes, onProductAttributeChanged } from '../Actions/index.js';
import {bindActionCreators} from 'redux';
import {connect} from 'react-redux';
import {Image, ScrollView, StyleSheet, View, Text, WebView, Slider, Button, TouchableOpacity} from 'react-native'
import PropTypes from 'prop-types'
import Header from './../../../resources/components/Header'
import Carousel from 'react-native-snap-carousel';


const styles = StyleSheet.create({
    wrapper: {
        height: 300
    },
    slide: {
        flex: 1,
        justifyContent: 'center',
        alignItems: 'center'
    },
})


class ProductScreen extends Component{

    constructor(props){
        super(props);
        this.state = {
            formdata: {},
            attributes: {}
        };
    }

    componentDidMount(){
        this.props.fetchProductDetail(this.props.navigation.getParam('id'));
        //this.props.fetchAttributes();
    }

    addToCartPressed(){

    }

    renderAttributes()
    {
        let attributes = []

        _.each(this.props.product.attrs, (attribute)=>{
            let options = []
            let selectedValue = null
            _.each(attribute.attributeValues, (value) => {
               options.push(<Picker.Item key={"option_"+value.id} label={value.title} value={value.id} />)
            })

            attributes.push(<View key={"attribute_"+attribute.id} style={{flex:1, flexDirection:'row', alignItems:'center'}}>
                <View style={{flex:.3}}><Text style={{textAlign:'center'}}>{attribute.title}</Text></View>
                <View style={{flex:.7}}>
                    <Picker
                        mode="dropdown"
                        selectedValue={this.state.attributes[attribute.id]}
                        placeholder={"Select"}
                        onValueChange={(itemValue, itemIndex) => this.props.onProductAttributeChanged(this.props.product.variants, this.state.attributes)}
                        style={customPicker}
                    >
                        { options }

                    </Picker>
                </View>


            </View>)
        })

        return attributes;
    }

    render(){
        let images = [];
        _.each(this.props.product.images, (image) => {
            images.push({
                source: {uri: image.file_thumbnails.LARGE}
            })
        });


        return(
            <Container>
                <Header navigation={this.props.navigation} title="Product Screen"/>
                <ScrollView>
                    <H2>{this.props.product.variant? this.props.product.variant.title: this.props.product.title}</H2>
                    {this.props.product.images &&
                    <Carousel
                        ref={(c) => { this._carousel = c; }}
                        data={this.props.product.images}
                        renderItem={({item, index}) => {
                            return (
                                <View style={styles.slide}>
                                    <Image source={{uri:item.file_thumbnails.MEDIUM}} style={{width: 300, height: 300}}/>
                                    <Text style={styles.title}>{ item.file_thumbnails.MEDIUM }</Text>
                                </View>
                            );
                        }}
                        sliderWidth={300}
                        itemWidth={280}
                    />
                    }
                    <View style={{height: 200}}>
                        <WebView source={{html:this.props.product.description}}/>
                    </View>

                        {this.renderAttributes()}
                    <View>
                        <Button onPress={this.addToCartPressed}
                                title="Add To Cart"
                        />
                        <TouchableOpacity>
                            <Text>Add to wishlist</Text>
                        </TouchableOpacity>
                    </View>
                </ScrollView>


            </Container>

        );
    }
}


function mapStateToProps(state, props){
    let id = props.navigation.getParam('id');
    let product = _.find(state.products,  (product) => {
        return parseInt(product.id) === parseInt(id);
    });
    return{
        product : product || {},
        attributes: state.attributes || []
    };
}

function matchDispatchToProps(dispatch, props){
    return bindActionCreators({fetchProductDetail: fetchProductDetail, fetchAttributes: fetchAttributes, onProductAttributeChanged:onProductAttributeChanged}, dispatch)
}

const customPicker = {
    borderLeftWidth:1,
    borderRightWidth:1,
    borderBottomWidth:1,
    borderTopWidth:1,
    borderColor:"#000000",
    height:30,
    width:'90%'
}

export default connect(mapStateToProps, matchDispatchToProps)(ProductScreen);

